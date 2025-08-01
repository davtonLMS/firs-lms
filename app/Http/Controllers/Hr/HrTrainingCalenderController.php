<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Import\ExcelImport;
use App\Jobs\TMCGenerateCertificate;
use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Department;
use App\Models\Division;
use App\Models\Training;
use App\Models\Trainingcalender;
use App\User;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Subsidiary;
use App\Models\TrainingCalenderStaff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

use App\Jobs\UploadStaffEmailForMarkAttendance;
use Illuminate\Support\Facades\Storage;

use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;

use Illuminate\Support\Facades\Log;
use App\Models\Mail;
use App\Jobs\SendEmail;

class HrTrainingCalenderController extends Controller
{
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'Training Calendar';
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            if (count($_GET) > 0) {
                if (isset($_GET['s'])) {
                    $searchTerm = $_GET['s'];
                    $this->data['trainingCalender'] = Trainingcalender::where('company_id', $company->id)
                        ->where(function ($query) use ($searchTerm) {
                            $query->where('title', 'LIKE', "%{$searchTerm}%");
                        })
                        ->with('training', 'calender_staffs.users')
                        ->withCount('training')
                        ->withCount('calender_staffs')
                        ->orderBy('created_at', 'desc')
                        ->paginate(20);
                }
            } else {
                $this->data['trainingCalender'] = Trainingcalender::where('company_id', $company->id)
                    ->with('training', 'calender_staffs.users')
                    ->withCount('training')
                    ->withCount('calender_staffs')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
            }
            $this->data['training'] = true;
            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->get();
            // dd($this->data['trainingCalender']);  
            return view('hr.calender.index')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function modifyview(Request $request, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['trainingCalender'] = Trainingcalender::where('company_id', $company->id)
                ->where('id', $id)
                ->with('training', 'calender_staffs.users')
                ->withCount('training')
                ->withCount('calender_staffs')
                ->orderBy('created_at', 'desc')
                ->first();


            $searchTerm = $request->query('s'); // cleaner than $_GET

            $query = Training::where('trainingcalender_id', $id);

            if (!empty($searchTerm)) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'LIKE', "%{$searchTerm}%");
                });
            }

            $this->data['training'] = $query->orderBy('created_at', 'desc')->paginate(20);
            // if (count($_GET) > 0) {
            //     if (isset($_GET['s'])) {
            //         $searchTerm = $_GET['s'];
            //         $this->data['training'] = Training::where('trainingcalender_id', $id)
            //             ->where(function ($query) use ($searchTerm) {
            //                 $query->where('title', 'LIKE', "%{$searchTerm}%");
            //             })
            //             ->orderBy('created_at', 'desc')
            //             ->paginate(20);
            //     }
            // } else {
            //     $this->data['training'] = Training::where('trainingcalender_id', $id)
            //         ->orderBy('created_at', 'desc')
            //         ->paginate(20);
            // }

            // dd($this->data['training']); 
            return view('hr.calender.modify')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function addStaffview(Request $request, $tcid, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;


            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();

            $this->data['staffs'] = TrainingCalenderStaff::where('trainingcalender_id', $tcid)->where('training_id', $id)->with(['users', 'users.gender'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // dd($this->data['staffs']);
            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->get();

            $this->data['department'] = Department::where('company_id', $company->id)
                ->orderBy('id', 'desc')->get();

            $this->data['division'] = Division::where('company_id', $company->id)
                ->orderBy('id', 'desc')->get();
            $this->data['subsidiary'] = Subsidiary::where('company_id', $company->id)
                ->orderBy('id', 'desc')->get();

            if (Cache::has("batchemailstatus")) {
                $cacheBatchRaw = json_decode(Cache::get("batchemailstatus"), true);
                $cacheBatch = collect($cacheBatchRaw)->sortByDesc('updated_at')->where("type", '=', 'trainingcalendar')->first();

                $this->data['batchId'] = $cacheBatch['batchId'];
            }


            return view('hr.calender.staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function viewattendance(Request $request, $tcid, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;


            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();

            $this->data['staffs'] = TrainingCalenderStaff::where('trainingcalender_id', $tcid)->where('training_id', $id)->with(['users', 'users.gender'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $this->data['unmarked'] = TrainingCalenderStaff::where('trainingcalender_id', $tcid)->where('training_id', $id)->where('attendance', 0)->with(['users', 'users.gender'])->get();
            //attendance - 0 = Not Marked , 1 = Approved present, 2 = Pending Approval, 3 = Abesent 

            return view('hr.calender.attendance')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function Markattendance(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'attendance' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }
            // dd($request->all());
            //attendance - 0 = Not Marked , 1 = Approved present, 2 = Pending Approval, 3 = Abesent 

            foreach ($request->attendance as $value) {
                $tcs = TrainingCalenderStaff::find($value);
                $tcs->attendance = 2;
                $tcs->save();
            }


            session(['success' => 'Attendance Marked successfully!']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }



    public function viewmarkedattendance(Request $request, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['staff_tab'] = true;
            $this->data['group_tab'] = false;
            $this->data['training'] = Training::where('trainingcalender_id', $id)->with('students')->get();

            //attendance - 0 = Not Marked , 1 = Approved present, 2 = Pending Approval, 3 = Abesent 

            $this->data['pending_approval'] = Training::where('trainingcalender_id', $id)
                ->whereHas('students', function ($query) {
                    $query->where('attendance', 2);
                })
                ->with('students')
                ->withCount([
                    'students as pending_approval_count' => function ($query) {
                        $query->where('attendance', 2);
                    }
                ])->paginate(20);


            $this->data['approved'] = Training::where('trainingcalender_id', $id)
                ->whereHas('students', function ($query) {
                    $query->where('attendance', 1);
                })
                ->with('students')
                ->withCount([
                    'students as approved_count' => function ($query) {
                        $query->where('attendance', 1);
                    }
                ])
                ->addSelect([
                    'date_of_approval' => TrainingCalenderStaff::select('updated_at')
                        ->whereColumn('training_id', 'trainings.id')
                        ->where('attendance', 1)
                        ->latest('updated_at') // Get the most recent updated_at
                        ->limit(1)
                ])
                ->paginate(20);



            return view('hr.calender.markedattendance')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function pendingapproval(Request $request, $tcid, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['staffs'] = TrainingCalenderStaff::where('trainingcalender_id', $tcid)->where('training_id', $id)->where('attendance', 2)->with(['users', 'users.gender'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();
            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();


            return view('hr.calender.pendingapproval')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function attendanceapproved(Request $request, $tcid, $id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['staffs'] = TrainingCalenderStaff::where('trainingcalender_id', $tcid)->where('training_id', $id)->where('attendance', 1)->with(['users', 'users.gender'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();
            $this->data['training'] = Training::where('trainingcalender_id', $tcid)->where('id', $id)->first();


            return view('hr.calender.approval')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function approveAttendance(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $action = $request->action;
            $staff_ids = $request->staff_ids;
            $training_id = $request->training_id;
            if ($action == 'approve') {
                if ($staff_ids == 'all') {
                    TrainingCalenderStaff::where('attendance', 2)->where('training_id', $training_id)->update(['attendance' => 1]);
                } else {
                    foreach ($staff_ids as $staff_id) {
                        $tcs = TrainingCalenderStaff::find($staff_id);
                        $tcs->attendance = 1;
                        $tcs->save();
                    }
                }

                //send attendance
                $users = TrainingCalenderStaff::where('attendance', 1)->where('training_id', $training_id)->where('certificate_sent', 0)->with('training')->get();
                foreach ($users as $key => $user) {
                    $resut =  $this->TMCgenerateCertificate($company, $user);
                    TrainingCalenderStaff::where('attendance', 1)->where('training_id', $training_id)->update(['certificate_sent' => 1]);
                }
            } else {
                if ($staff_ids == 'all') {
                    TrainingCalenderStaff::where('attendance', 2)->where('training_id', $training_id)->update(['attendance' => 3]);
                } else {
                    foreach ($staff_ids as $staff_id) {
                        $tcs = TrainingCalenderStaff::find($staff_id);
                        $tcs->attendance = 3;
                        $tcs->save();
                    }
                }
            }
            session(['success' => 'Attendance Marked successfully!']);
            return "success";
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    private function TMCgenerateCertificate($company, $training_staff)
    {

        //get certificate type
        $certificate_type = Certificate::where('id', $company->physical_calender_id)->first();
        if (!is_object($certificate_type)) {
            $certificate_type = Certificate::where('slug', 'default')->first();
        }
        //check if file exists
        $path = base_path('public/certs/');

        $reference = $training_staff->id . strtotime($training_staff->created_at);

        $file_name = $path . $reference . '.pdf';
        $url = config('app.domain') . "/tmscertview/" . $training_staff->id .  "?t=now";

        $certificate_path = 'certs/' . $reference . '.pdf';

        $certificate_user = new Certificate_user();
        $certificate_user->company_id = $company->id;
        $certificate_user->certificate_id = $certificate_type->id;
        // $certificate_user->course_id = $training_staff->training->id;
        $certificate_user->training_id = $training_staff->training->id;
        $certificate_user->user_id = $training_staff->user_id;
        $certificate_user->url = $url;
        $certificate_user->filename = $file_name;
        $certificate_user->path = $certificate_path;
        $certificate_user->save();

        //update the tmc staff table to show certificate generated 

        TMCGenerateCertificate::dispatch($certificate_user);
    }
    public function uploadCalender(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'excel' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }

            $company = $request->tenant;
            $trainC = new Trainingcalender();
            $trainC->company_id = $company->id;
            $trainC->title = $request->title;
            $trainC->start_date = $request->start_date;
            $trainC->end_date = $request->end_date;
            $trainC->save();

            if ($request->hasFile('excel')) {
                if ($request->file('excel')->isValid()) {

                    $rows = Excel::toArray(new ExcelImport(), request()->file('excel'));
                    if (is_array($rows[0])) {
                        $i = 0;
                        $m = 0;
                        foreach ($rows[0] as $item) {
                            # code...
                            if ($i > 0) {
                                $trainC->id;
                                $training_title = $item[1];
                                $training_description = $item[2];
                                $training_type   = $item[3];
                                $training_cat = $item[4];
                                $training_start_date = $item[5];
                                $training_end_date = $item[6];
                                $training_start_time = $item[7];
                                $training_end_time = $item[8];
                                $training_recurring = $item[9];
                                $training_frequency = $item[10];
                                $training_instrutor_name = $item[11];
                                $material_links = $item[12];
                                $location = $item[13];



                                if (isset($training_title) && isset($training_type) && isset($training_start_date)) {

                                    $baseDateSD = Carbon::create(1900, 1, 1)->addDays($training_start_date - 2);
                                    $formatedSD = $baseDateSD->format('Y-m-d');
                                    $baseDateED = Carbon::create(1900, 1, 1)->addDays($training_end_date - 2);
                                    $formatedED = $baseDateED->format('Y-m-d');

                                    $secondsInDay = 86400;
                                    $timeInSecondsST = $training_start_time * $secondsInDay; // Convert fraction to seconds
                                    $formattedTimeST = gmdate('H:i:s', $timeInSecondsST);

                                    $timeInSecondsET = $training_end_time * $secondsInDay; // Convert fraction to seconds
                                    $formattedTimeET = gmdate('H:i:s', $timeInSecondsET);

                                    // dd($formatedSD, $formatedED, $formattedTimeST, $formattedTimeET);
                                    // Combine date and time to form datetime strings
                                    $formattedStartDatetime = $formatedSD . ' ' . $formattedTimeST;
                                    $formattedEndDatetime = $formatedED . ' ' . $formattedTimeET;

                                    // dd($formattedStartDatetime, $formattedEndDatetime);s

                                    $training = new Training();
                                    $training->trainingcalender_id = $trainC->id;
                                    $training->title = $training_title;
                                    $training->description = $training_description;
                                    $training->type = $training_type;
                                    $training->category = $training_cat;
                                    $training->start_date = $formatedSD;
                                    $training->end_date = $formatedED;
                                    $training->start_time = $formattedTimeST;
                                    $training->end_time =  $formattedTimeET;
                                    $training->recurring = $training_recurring;
                                    $training->frequency = $training_frequency;
                                    $training->instructor = $training_instrutor_name;
                                    $training->extra_material_link = $material_links;
                                    $training->location = $location;
                                    $training->save();
                                }
                            }
                            $i++;
                        }

                        session(['success' => $m . 'Training Calender created successfully!']);
                        return redirect('hr/training-calender');
                    }
                }
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function EditCalender(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'id' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }

            $tc = Trainingcalender::find($request->id);
            $tc->title = $request->title;
            $tc->start_date = $request->start_date;
            $tc->end_date = $request->end_date;
            $tc->save();
            session(['success' => 'Training Calender updated successfully!']);
            return redirect('hr/training-calender');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addCalender(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'mode' => 'required',
                'instructor' => 'required',
                'calendar_id' => 'required',
                'material_link' => 'required',
                'location' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }
            // dd($request->all());

            $startDateTime = Carbon::parse($request->start_date);
            $endDateTime = Carbon::parse($request->end_date);

            $training = new Training();
            $training->trainingcalender_id = $request->calendar_id;
            $training->title = $request->title;

            $training->type = $request->mode;

            // $training->start_date = $request->start_date;
            // $training->end_date = $request->end_date;

            $training->start_date = $startDateTime->toDateString(); // e.g., "2025-07-24"
            $training->start_time = $startDateTime->toTimeString(); // e.g., "00:33:00"

            $training->end_date = $endDateTime->toDateString(); // e.g., "2025-07-25"
            $training->end_time = $endDateTime->toTimeString();

            $training->instructor = $request->instructor;
            $training->extra_material_link = $request->material_link;
            $training->location = $request->location;
            $training->save();

            session(['success' => 'Training created successfully!']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function EditTraining(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'training_id' => 'required',
                'mode' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }

            $startDateTime = Carbon::parse($request->start_date);
            $endDateTime = Carbon::parse($request->end_date);

            $tc = Training::find($request->training_id);
            $tc->title = $request->title;
            // $tc->start_date = $request->start_date;
            // $tc->end_date = $request->end_date;
            $tc->start_date = $startDateTime->toDateString(); // e.g., "2025-07-24"
            $tc->start_time = $startDateTime->toTimeString(); // e.g., "00:33:00"

            $tc->end_date = $endDateTime->toDateString(); // e.g., "2025-07-25"
            $tc->end_time = $endDateTime->toTimeString();
            $tc->type = $request->mode;
            if ($request->instructor) {
                $tc->instructor = $request->instructor;
            }
            if ($request->material_link) {
                $tc->extra_material_link = $request->material_link;
            }
            if ($request->location) {
                $tc->location = $request->location;
            }
            $tc->save();
            session(['success' => 'Training updated successfully!']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function addStaff(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'tcalender_id' => 'required',
                'calendar_id' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }
            // dd($request->all());
            $userIds = $request->user_id;
            $calendar_id = $request->calendar_id;
            $tcalender_id = $request->tcalender_id;
            $department = $request->department;
            $subsidiary = $request->subsidiary;
            $division = $request->division;

            $training = Training::find($calendar_id);
            $trainingCalender = TrainingCalender::find($tcalender_id);

            // dd($training, $trainingCalender);
            if ($userIds) {
                foreach ($userIds as $user_id) {
                    $is_exist = TrainingCalenderStaff::where('user_id', $user_id)
                        ->where('trainingcalender_id', $tcalender_id)
                        ->where('training_id', $calendar_id)
                        ->first();
                    if (is_object($is_exist)) {
                        continue;
                    }


                    $trainingStaff = new TrainingCalenderStaff();
                    $trainingStaff->trainingcalender_id = $tcalender_id;
                    $trainingStaff->user_id = $user_id;
                    $trainingStaff->training_id = $calendar_id;
                    $trainingStaff->save();

                    $user = User::find($user_id);
                    if ($user && $training && $trainingCalender) {
                        $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                        $emailContent .= "You have been enrolled in a training session. See details below:<br><br>";
                        $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                        $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                        $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                        $mailer = new Mail();
                        $mailer->subject = 'Training Enrollment Notification';
                        $mailer->to = $user->email;
                        $mailer->content = $emailContent;
                        $mailer->company_id = $trainingCalender->company_id;
                        $mailer->save();

                        SendEmail::dispatch($mailer);
                        Log::info("Enrollment email sent to {$user->email} for training: {$training->title}");
                    } else {
                        Log::warning("Could not send enrollment email to user ID: {$user_id} – data missing");
                    }
                }
            }

            if ($department) {
                foreach ($department as $dept_id) {
                    // Get all staff members associated with the department
                    $staffMembers = User::where('department_id', $dept_id)->pluck('id');

                    foreach ($staffMembers as $user_id) {
                        $is_exist = TrainingCalenderStaff::where('user_id', $user_id)
                            ->where('trainingcalender_id', $tcalender_id)
                            ->where('training_id', $calendar_id)
                            ->first();

                        if (is_object($is_exist)) {
                            continue;
                        }


                        $trainingStaff = new TrainingCalenderStaff();
                        $trainingStaff->trainingcalender_id = $tcalender_id;
                        $trainingStaff->user_id = $user_id;
                        $trainingStaff->training_id = $calendar_id;
                        $trainingStaff->save();

                        $user = User::find($user_id);
                        if ($user && $training && $trainingCalender) {
                            $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                            $emailContent .= "You have been enrolled in a training session. See details below:<br><br>";
                            $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                            $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                            $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                            $mailer = new Mail();
                            $mailer->subject = 'Training Enrollment Notification';
                            $mailer->to = $user->email;
                            $mailer->content = $emailContent;
                            $mailer->company_id = $trainingCalender->company_id;
                            $mailer->save();

                            SendEmail::dispatch($mailer);
                            Log::info("Enrollment email sent to {$user->email} for training: {$training->title}");
                        } else {
                            Log::warning("Could not send enrollment email to user ID: {$user_id} – data missing");
                        }
                    }
                }
            }

            if ($subsidiary) {
                foreach ($subsidiary as $dept_id) {
                    // Get all staff members associated with the subsidiary
                    $staffMembers = User::where('subsidiary_id', $dept_id)->pluck('id');

                    foreach ($staffMembers as $user_id) {
                        $is_exist = TrainingCalenderStaff::where('user_id', $user_id)
                            ->where('trainingcalender_id', $tcalender_id)
                            ->where('training_id', $calendar_id)
                            ->first();

                        if (is_object($is_exist)) {
                            continue;
                        }

                        $trainingStaff = new TrainingCalenderStaff();
                        $trainingStaff->trainingcalender_id = $tcalender_id;
                        $trainingStaff->user_id = $user_id;
                        $trainingStaff->training_id = $calendar_id;
                        $trainingStaff->save();

                        $user = User::find($user_id);
                        if ($user && $training && $trainingCalender) {
                            $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                            $emailContent .= "You have been enrolled in a training session. See details below:<br><br>";
                            $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                            $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                            $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                            $mailer = new Mail();
                            $mailer->subject = 'Training Enrollment Notification';
                            $mailer->to = $user->email;
                            $mailer->content = $emailContent;
                            $mailer->company_id = $trainingCalender->company_id;
                            $mailer->save();

                            SendEmail::dispatch($mailer);
                            Log::info("Enrollment email sent to {$user->email} for training: {$training->title}");
                        } else {
                            Log::warning("Could not send enrollment email to user ID: {$user_id} – data missing");
                        }
                    }
                }
            }

            if ($division) {
                foreach ($division as $dept_id) {
                    // Get all staff members associated with the division
                    $staffMembers = User::where('division_id', $dept_id)->pluck('id');

                    foreach ($staffMembers as $user_id) {
                        $is_exist = TrainingCalenderStaff::where('user_id', $user_id)
                            ->where('trainingcalender_id', $tcalender_id)
                            ->where('training_id', $calendar_id)
                            ->first();

                        if (is_object($is_exist)) {
                            continue;
                        }


                        $trainingStaff = new TrainingCalenderStaff();
                        $trainingStaff->trainingcalender_id = $tcalender_id;
                        $trainingStaff->user_id = $user_id;
                        $trainingStaff->training_id = $calendar_id;
                        $trainingStaff->save();
                        $user = User::find($user_id);
                        if ($user && $training && $trainingCalender) {
                            $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                            $emailContent .= "You have been enrolled in a training session. See details below:<br><br>";
                            $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                            $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                            $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                            $mailer = new Mail();
                            $mailer->subject = 'Training Enrollment Notification';
                            $mailer->to = $user->email;
                            $mailer->content = $emailContent;
                            $mailer->company_id = $trainingCalender->company_id;
                            $mailer->save();

                            SendEmail::dispatch($mailer);
                            Log::info("Enrollment email sent to {$user->email} for training: {$training->title}");
                        } else {
                            Log::warning("Could not send enrollment email to user ID: {$user_id} – data missing");
                        }
                    }
                }
            }

            session(['success' => 'Staff Added to Training Calender successfully!']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function uploadFileForMaxStaffAssignment(Request $request)
    {

        try {
            $company = $request->tenant;
            $validator = Validator::make($request->all(), [
                'tcalender_id' => 'required',
                'calendar_id' => 'required',
                'excel' => 'required|mimes:xlsx,xls'
            ]);

            if ($validator->fails()) {
                return back()->with('error', $validator->messages()->first());
            }

            $calendar_id = $request->calendar_id;
            $tcalender_id = $request->tcalender_id;

            if (!$request->hasFile('excel') || !$request->file('excel')->isValid()) {
                return redirect("hr/training-calender/training/staffs/$tcalender_id/$calendar_id")->withErrors(['excel' => 'Invalid or missing Excel file.']);
            }

            // Store file
            $file = $request->file('excel');
            $filename = uniqid('excel_', true) . '.' . $file->getClientOriginalExtension();
            $storedPath = $file->storeAs('temp_uploads', $filename);

            if (!$storedPath) {
                return redirect("hr/training-calender/training/staffs/$tcalender_id/$calendar_id")->withErrors(['excel' => 'File upload failed.']);
            }

            $absolutePath = Storage::path($storedPath);
            $rows = Excel::toArray(new ExcelImport(), $absolutePath);
            $rows = $rows[0] ?? [];

            if (empty($rows)) {
                return redirect("hr/training-calender/training/staffs/$tcalender_id/$calendar_id")
                    ->withErrors(['excel' => 'Excel file is empty or not readable.']);
            }

            // Remove header row
            array_shift($rows);

            $jobs = collect($rows)->map(function ($row) use ($tcalender_id, $calendar_id, $company) {
                $email = trim($row[0]);
                return new UploadStaffEmailForMarkAttendance($company->id, $email, $tcalender_id, $calendar_id);
            })->filter()->toArray();

            if (empty($jobs)) {
                return redirect("hr/training-calender/training/staffs/$tcalender_id/$calendar_id")->withErrors(['excel' => 'No valid rows found in Excel.']);
            }

            $batch = Bus::batch($jobs)->then(function (Batch $batch) {})->finally(function (Batch $batch)  use ($storedPath) {
                Storage::delete($storedPath);
                $key = "missing_emails_batch_" . $batch->id;
                $missingEmails = Cache::get($key, []);

                if (!empty($missingEmails)) {
                    // Send email to admin
                    // Mail::to('admin@example.com')->send(new \App\Mail\MissingStaffEmails($missingEmails));
                    // Cache::forget($key); // Clean up
                }
            })->dispatch();


            $batches = json_decode(Cache::get('batchemailstatus', '{}'), true);

            $batches[$batch->id] = [
                'batchId' => $batch->id,
                'progress' => $batch->progress(),
                'status' => $batch->status,
                "type" => "trainingcalendar",
                'update_at' => now()->toDateTimeString()
            ];

            Cache::put("batchemailstatus", json_encode($batches));

            return  redirect("hr/training-calender/training/staffs/$tcalender_id/$calendar_id")->with([
                'success' => 'Operation is running in the background.'
            ]);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function deleteStaff(Request $request)
    {

        try {
            // dd($request->all());
            $validator = Validator::make($request->all(), [
                'staff_train_id' => 'required',
                'calender_id' => 'required',
                'traning_id' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }


            DB::table('training_calender_staff')->where('user_id', $request->input('staff_train_id'))->where('trainingcalender_id', $request->input('calender_id'))->where('traning_id', $request->input('traning_id'))->delete();
            session(['success' => 'Staff deleted from Training Calender successfully!']);
            return "success";
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function deleteTC(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'calender_id' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }


            DB::table('training_calender_staff')->where('trainingcalender_id', $request->input('calender_id'))->delete();
            DB::table('trainings')->where('trainingcalender_id', $request->input('calender_id'))->delete();
            DB::table('trainingcalenders')->where('id', $request->input('calender_id'))->delete();
            session(['success' => 'Training Calender Deleted successfully!']);
            return "success";
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
