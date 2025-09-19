<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;

use App\Import\ExcelImport;
use App\Jobs\AssignCoursesToDepartment;
use App\Jobs\AssignCoursesToDivision;
use App\Jobs\AssignCoursesToSubsidiary;
use App\Jobs\AssignCourseToGroup;
use App\Jobs\AssignDepartmentCoursesToStaff;
use App\Jobs\AssignStaffsToGroup;
use App\Jobs\DeleteDepartmentCourses;
use App\Jobs\DisableAssignedGroupCourses;
use App\Jobs\DisableAssignedUserDepartmentCourses;
use App\Jobs\EnableAssignedGroupCourses;
use App\Jobs\OnboardStaffsToGroup;
use App\Jobs\SendEmail;
use App\Models\CompanyActivityLog;
use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_company;
use App\Models\Course_department;
use App\Models\Course_division;
use App\Models\Course_duration;
use App\Models\Course_group;
use App\Models\Course_subsidiary;
use App\Models\Course_user;
use App\Models\CourseMode;
use App\Models\Department;
use App\Models\Division;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Group_staff_job;
use App\Models\Mail;
use App\Models\Onboardgroup;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subsidiary;
use App\Models\UploadStaff;
use App\ThirdParty\Goservice;
use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HrStaffController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $page_count = 30;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'staff';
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

            $this->data['staff_page'] = 'yes';
            $this->data['ajax_url'] = url('hr/json/getstaff/' . $company->id);

            $staff_role_id = Role::getId('staff');
            $this->data['gender'] = Gender::all();
            $this->data['departments'] = $this->data['department'] = Department::where('company_id', $company->id)->orderBy('name', 'asc')->get();
            $this->data['divisions'] = $this->data['division'] = Division::where('company_id', $company->id)->orderBy('name', 'asc')->get();
            $this->data['staff_tab'] = false;
            $this->data['group_tab'] = false;
            $active_tab = session()->pull('active_tab');
            if (!is_null($active_tab)) {
                switch ($active_tab) {
                    case "group":
                        $this->data['group_tab'] = true;
                        break;

                    case "staff":
                        $this->data['staff_tab'] = true;
                        break;

                    default:
                        $this->data['staff_tab'] = true;
                        break;
                }
            } else {
                $this->data['staff_tab'] = true;
            }

            // firstname, lastname, staffid, email, id, subsidiary, department_id, created_at, division_id, stafflevel, job_title, gender_id, phone

            $staffs = User::where('company_id', $company->id)
                ->where('role_id', $staff_role_id)
                ->select('firstname', 'lastname', 'staffid', 'subsidiary_id', 'email', 'id', 'department_id', 'created_at', 'division_id', 'stafflevel', 'job_title', 'gender_id', 'phone')
                ->orderBy('id', 'desc');

            // $staffs->load(['subsidiary', 'gender', 'division']);

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if ($_GET['sd'] != "" && $_GET['sd'] != "")
                    $staffs->whereBetween('created_at', [$fromDate, $toDate]);
            }

            if (isset($_GET['gid'])) {
                if ($_GET['gid'] != "")
                    $staffs->where('gender_id', $_GET['gid']);
            }

            if (isset($_GET['did'])) {
                if ($_GET['did'] != "")
                    $staffs->where('department_id', $_GET['did']);
            }

            if (isset($_GET['s'])) {
                $searchTerm = $_GET['s'];
                $staffs->whereRaw("MATCH (`firstname`,`lastname`,`email`,`staffid`) AGAINST ('" . $searchTerm . "')");
            }

            $this->data['staffs'] = $staffs->paginate(30); 


            $this->data['company_courses'] = Course_company::where('company_id', $company->id)
                ->has('course')
                ->has('company')
                ->get();


            $groups = Group::where('company_id', $company->id)
                ->orderBy('id', 'desc');

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                $groups->whereBetween('created_at', [$fromDate, $toDate]);
            }
            $this->data['groups'] = $groups->get();

            $this->data['company_groups'] = Group::where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->get();

            if (isset($_POST) && !empty($_POST)) {

                $slug = Str::slug($request->input('group_name'));

                $is_exist = Group::where('slug', $slug)
                    ->where('company_id', $company->id)
                    ->first();

                if (!is_object($is_exist)) {
                    $group = new Group();
                    $group->company_id = $company->id;
                    $group->name = $request->input('group_name');
                    $group->slug = $slug;
                    $group->status_id = Status::getId('active');
                    $group->save();

                    if ($group) {
                        session(['active_tab' => 'group']);
                        return redirect('hr/staff')->with('success', 'Learning Group Created!');
                    }
                } else {
                    session(['active_tab' => 'group']);
                    return redirect('hr/staff')->with('error', 'Learning Group already exists!');
                }
            }

            return view('hr.staff.hrstaff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function add(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'firstname' => 'required',
                'lastname' => 'required',
                'gender_id' => 'required',
                'department_id' => 'required',
                'division_id' => 'required',
                'job_title' => 'required',
            ]);
            if ($validator->fails()) {

                $errorString = implode(" | ", $validator->messages()->all());
                session(['error' => $errorString]);
                return back();
            }


            $this->data['company'] = $company = $request->tenant;

            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id') ?? '';
            $staff_id = $request->input('staff_id') ?? '';
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level') ?? '';
            $active_status_id = Status::getId('active');
            $division_id = $request->input('division_id') ?? '';
            $job_title = $request->input('job_title') ?? '';

            //check if email exists in database
            $user_exist = User::where('email', $email)->first();

            if (is_object($user_exist)) {
                session(['error' => 'email exists, please use another!']);
                return back();
            } else {
                //check if phone exists in database
                if ($staff_phone == "") {
                    $staff_phone = uniqid();
                }
                $phone_exist = User::where('phone', $staff_phone)->first();

                if (is_object($phone_exist)) {
                    session(['error' => 'phone number exists, please use another!']);
                    return back();
                }

                $password = uniqid();
                $user = new User();
                $user->company_id = $company->id;
                $user->department_id = $department_id;
                $user->firstname = $firstname;
                $user->lastname = $lastname;
                $user->email = $email;
                $user->gender_id = $gender_id;
                $user->phone = is_null($staff_phone) ? '' : $staff_phone;
                $user->staffid = $staff_id;
                $user->stafflevel = $staff_level;
                $user->role_id = Role::getId('staff');
                $user->email_verified_at = date('Y-m-d');
                $user->status_id = $active_status_id;
                $user->password = Hash::make($password);
                $user->division_id = $division_id;
                $user->job_title = $job_title;
                $user->save();


                //send email
                $mail = new Mail;
                $mail->subject = 'Welcome to ' . getConfig('app.name');
                if ($company->domain == "providusacademy") {
                    $mail->subject = "Welcome to PRODEMY";
                }
                if ($company->domain == "armacademy") {
                    $mail->subject = "Welcome to ARM Academy";
                }
                $mail->to = $email;
                $mail->company_id = $company->id;
                $user_name =  $user->firstname . ' ' . $user->lastname;

                $url = 'https://' . $company->domain . '.' . config('app.domain');
                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->url != "") {
                    $url = $company->url;
                    $loginUrl = $company->url . '/login';
                }


                $msg = Emailcontent::getContent('welcome-staff');
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{url}}', $url, $msg);
                $msg = str_replace('{{company}}', $company->name, $msg);
                $msg = str_replace('{{email}}', $email, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);
                if (is_object($user_exist)) {
                    $msg = str_replace('{{password}}', "Use your existing password", $msg);
                } else {
                    $msg = str_replace('{{password}}', $password, $msg);
                }

                if ($company->domain == "providusacademy") {
                    $mail->template = "providus";
                }

                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);

                session(['success' => 'Staff added!']);
            }


            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editStaff(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'firstname' => 'required',
                'lastname' => 'required',
                'staff_phone' => 'required',
                'gender_id' => 'required',
                'department_id' => 'required',
                'user_id' => 'required|integer|exists:users,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }


            $company = $request->tenant;

            $user = User::find($request->input('user_id'));

            $changeEmail = false;

            if ($user->email != $request->input('email')) {
                $changeEmail = true;
            }

            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id') ?? '';
            $staff_id = $request->input('staff_id') ?? '';
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level') ?? '';
            $division_id = $request->input('division_id') ?? '';
            $job_title = $request->input('job_title') ?? '';

            $phone_exist = User::where('phone', $staff_phone)->where('id', '!=', $user->id)->first();

            if (is_object($phone_exist)) {
                return redirect('hr/staff')->with('error', 'phone number exists, please use another!');
            }

            $user->department_id = $department_id;
            $user->firstname = $firstname;
            $user->lastname = $lastname;
            $user->email = $email;
            $user->gender_id = $gender_id;
            $user->phone = $staff_phone;
            $user->staffid = $staff_id;
            $user->stafflevel = $staff_level;
            $user->division_id = $division_id;
            $user->job_title = $job_title;
            $user->save();

            if ($changeEmail == true) {

                //send email
                $mail = new Mail;
                $mail->subject = 'Update Profile';
                $mail->to = $email;
                $mail->company_id = $company->id;


                $content = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                $content .= "Your profile has just been updated on " . config('app.name') . ", See details below...<br><br>";
                //                $content .= 'Portal: <b>{{url}}</b><br>';
                $content .= 'Username: <b>' . $email . '</b><br>';

                $mail->content = $content;
                $mail->save();
                SendEmail::dispatch($mail);
            }

            return redirect('hr/staff')->with('success', 'Staff record edited!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function deleteStaffs(Request $request)
    {
        try {

            if ($request->input('type') == "delete") {
                DB::table('users')->whereIn('id', $request->input('uid'))->delete();
                DB::table('group_staff')->whereIn('user_id', $request->input('uid'))->delete();
            }
            return response()->json(['status' => true], 200);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function upload(Request $request)
    {
        try {
            $company = $request->tenant;

            if ($request->hasFile('excel')) {
                if ($request->file('excel')->isValid()) {

                    $url = 'https://' . $company->domain . '.' . config('app.domain');

                    $uploadStaff = new UploadStaff();
                    $path = $request->file('excel')->store('');

                    $uploadStaff->path = public_path('images/' . $path);
                    $uploadStaff->company_id = $company->id;
                    $uploadStaff->url = $url;
                    $uploadStaff->save();

                    $gender_male = Gender::where('name', 'Male')->first();
                    $gender_female = Gender::where('name', 'Female')->first();

                    $staff_role_id = Role::getId('staff');
                    $active_status_id = Status::getId('active');
                    $today = date('Y-m-d');

                    $mail_template = Emailcontent::getContent('welcome-staff');

                    //to save excel in my local
                    // $rows = Excel::toArray(new ExcelImport(), $request->file('excel'));

                    //to save excel in prod
                    $rows = Excel::toArray(new ExcelImport(), $uploadStaff->path);


                    if (is_array($rows[0])) {
                        $i = 0;
                        $m = 0;
                        // Get the header row (assuming it's the first row)
                        $header = $rows[0][0];
                        $lastColumnHeader = isset($header[9]) ? strtolower(trim($header[9])) : '';

                        // dd($header, $lastColumnHeader);
                        foreach ($rows[0] as $index => $item) {
                            # code...
                            if ($i > 0) {

                                $subsidiaryName = '';
                                $jobTitle = '';

                                $firstname = isset($item[0]) ? $item[0] : '';
                                $lastname = isset($item[1]) ? $item[1] : '';
                                $email   = isset($item[2]) ? $item[2] : '';
                                $staff_id = isset($item[3]) ? $item[3] : '';
                                $staff_phone = isset($item[4]) ? $item[4] : uniqid() . time();
                                $staff_level = isset($item[5]) ? $item[5] : '';
                                $gender_name = isset($item[6]) ? $item[6] : '';
                                $departmentName = isset($item[7]) ? $item[7] : '';
                                $divisionName = isset($item[8]) ? $item[8] : '';
                                $subsidiaryName = isset($item[9]) ? $item[9] : '';

                                // if ($lastColumnHeader === 'subsidiary') {
                                //     $subsidiaryName = isset($item[9]) ? $item[9] : '';
                                //     // Process subsidiary as needed...
                                // } else {
                                //     $jobTitle = isset($item[9]) ? $item[9] : '';
                                //     // Process job title as needed...
                                // }

                                $departmentSlug = Str::slug($departmentName);

                                if (isset($firstname) && isset($lastname) && isset($email)) {

                                    //check if department exist
                                    if ($departmentName != '') {
                                        $department = Department::where('slug', $departmentSlug)->where('company_id', $company->id)->first();
                                    }


                                    if ($subsidiaryName != "") {
                                        $subsidiarySlug = Str::slug($subsidiaryName);
                                        $subsidiary = Subsidiary::where('slug', $subsidiarySlug)->where('company_id', $company->id)->first();

                                        if (!is_object($subsidiary)) {
                                            $subsidiary = new Subsidiary();
                                            $subsidiary->company_id = $company->id;
                                            $subsidiary->name = $subsidiaryName;
                                            $subsidiary->slug = $subsidiarySlug;
                                            $subsidiary->save();
                                        }
                                    }

                                    if ($divisionName != "") {
                                        $divisionSlug = Str::slug($divisionName);
                                        $division = Division::where('slug', $divisionSlug)->where('company_id', $company->id)->first();

                                        if (!is_object($division)) {
                                            $division = new Division();
                                            $division->company_id = $company->id;
                                            $division->name = $divisionName;
                                            $division->slug = $divisionSlug;
                                            $division->save();
                                        }
                                    }

                                    if (!is_object($department)) {
                                        //department does not exist, create a new one
                                        $department = new Department();
                                        $department->company_id = $company->id;
                                        $department->name = $departmentName;
                                        $department->slug = $departmentSlug;
                                        $department->save();
                                    }




                                    $gender_id = (strtolower($gender_name) == 'male') ? $gender_male->id : $gender_female->id;

                                    //check if email exists in database
                                    //                        $user_exist = User::where('email',$email)->orWhere('phone',$staff_phone)->first();
                                    $user_exist = User::where('email', $email)->first();

                                    if (is_object($user_exist)) {
                                        $user = $user_exist;
                                    } else {
                                        //check if phone exists in database
                                        $password = 'dav@2345nju';
                                        $user = new User();
                                        $user->company_id = $company->id;
                                        $user->subsidiary_id = $subsidiary->id ?? 0;
                                        $user->division_id = $division->id ?? 0;
                                        $user->department_id = $department->id ?? 0;
                                        $user->staffid = $staff_id;
                                        $user->stafflevel = $staff_level;
                                        $user->firstname = $firstname;
                                        $user->lastname = $lastname;
                                        $user->email = $email;
                                        $user->gender_id = $gender_id;
                                        $user->phone = $staff_phone;
                                        $user->role_id = $staff_role_id;
                                        $user->email_verified_at = $today;
                                        $user->status_id = $active_status_id;
                                        $user->job_title = $jobTitle ?? null;
                                        $user->password = Hash::make($password);
                                        $user->save();


                                        //send email
                                        $mail = new Mail;
                                        $mail->subject = 'Welcome to ' . getConfig('app.name');
                                        $mail->to = $email;
                                        $mail->company_id = $company->id;
                                        $mail->se = 1;
                                        $user_name =  $user->firstname . ' ' . $user->lastname;
                                        $loginUrl = $url . '/login';


                                        $msg = $mail_template;
                                        $msg = str_replace('{{name}}', $user_name, $msg);
                                        $msg = str_replace('{{url}}', $url, $msg);
                                        $msg = str_replace('{{company}}', $company->name, $msg);
                                        $msg = str_replace('{{email}}', $email, $msg);
                                        $msg = str_replace('{{login}}', $loginUrl, $msg);
                                        if (is_object($user_exist)) {
                                            $msg = str_replace('{{password}}', "Use your existing password", $msg);
                                        } else {
                                            $msg = str_replace('{{password}}', $password, $msg);
                                        }
                                        $mail->content = $msg;
                                        $mail->save();

                                        $this->sendMailWebhook($mail);
                                        // SendEmail::dispatch($mail)->delay(now()->addSeconds( $index * 60));

                                        $m++;
                                    }
                                }
                            }
                            $i++;
                        }
                    }
                }
            }

            return redirect('hr/staff')->with('success', 'Excel uploaded for processing!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function sendMailWebhook($mail)
    {
        $payload = [
            'subject'     => $mail->subject,
            'to'          => $mail->to,
            'company_id'  => $mail->company_id,
            'content'     => $mail->content,
        ];

        // $response = Http::post('https://test.davtonlms.com/api/firsmailwebhook', $payload);
        $response = Http::withOptions(['verify' => false])
            ->post('https://test.davtonlms.com/api/firsmailwebhook', $payload);

        if ($response->successful()) {
            Log::info('Mail webhook sent successfully', [
                'subject' => $mail->subject,
                'to' => $mail->to,
                'company_id' => $mail->company_id,
            ]);
            return true;
        } else {
            Log::info('Failed to send mail webhook', ['response' => $response->body()]);
            // Log error or throw exception
            logger()->error('Failed to send mail webhook', ['response' => $response->body()]);
            return false;
        }
    }
    public function uploadLearningGroupBatch(Request $request)
    {
        try {
            $company = $request->tenant;
            $group_id = $request->input('group_id');
            $getStaffJob = Group_staff_job::where('company_id', $company->id)->where('group_id', $request->input('group_id'))->first();
            $newUserIds =  $this->ExtractIDfromUpload($request->file('excel'), $company, $request->input('group_id'));

            if (empty($newUserIds)) {

                return back()->with('error', 'No valid user record or already user in this learning group found in the uploaded Excel file.');
            }


            if (is_object($getStaffJob)) {

                $existingUsers = explode(', ', $getStaffJob->users);
                if (!is_array($newUserIds)) {
                    $newUserIds = [$newUserIds];
                }

                $updatedUsers = array_unique(array_merge($existingUsers, $newUserIds));
                $getStaffJob->users = implode(', ', $updatedUsers);

                $getStaffJob->save();

                // Adding new users to the existing courses 

                $courseIds = Course_group::where('group_id', $group_id)->pluck('course_id')->toArray();
                foreach ($courseIds as $course_id) {
                    //check if duration has been set for course
                    $course_duration = Course_duration::where('company_id', $company->id)
                        ->where('course_id', $course_id)
                        ->orderBy('id', 'desc')
                        ->first();


                    if (!is_object($course_duration)) {
                        return redirect('hr/staff')->with('error', 'Please set a duration for this course, before assigning');
                    }

                    do {
                        $reference = "cus" . $course_id . time();
                        $is_exist = Course_user::where('reference', $reference)->first();
                    } while (!is_null($is_exist));


                    foreach ($newUserIds as $user_id) {
                        $course = Course::find($course_id);
                        $is_exist = Course_user::where('user_id', $user_id)
                            ->where('course_id', $course_id)
                            ->where('company_id', $company->id)
                            ->whereNull('visible')
                            ->first();

                        if (is_object($is_exist)) {
                            continue;
                        }

                        $staff = User::find($user_id);


                        $course_user = new Course_user();
                        $course_user->user_id = $user_id;
                        $course_user->course_id = $course_id;
                        $course_user->reference = $reference;
                        $course_user->assigned_date = date('Y-m-d H:i:s');
                        $course_user->status_id = Status::getId('not-started');
                        $course_user->company_id = $company->id;
                        $course_user->course_duration_id = $course_duration->id;
                        $course_user->course_mode_id = CourseMode::getId('assigned');
                        $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                        $course_user->department_id = $staff->department_id;
                        $course_user->save();

                        $email_notification = Email_notification::getId('assign-course');
                        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

                        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                        if ($company->url != "") {
                            $loginUrl = $company->url . '/login';
                        }

                        if ($course_user) {
                            //send email
                            $mail = new Mail;
                            $mail->subject = 'Learning Group Course Assignment';
                            $mail->to = $staff->email;
                            $mail->user_id = $staff->id;
                            $mail->company_id = $company->id;
                            $mail->email_notification_id = $email_notification_id;
                            $user_name =  $staff->firstname . ' ' . $staff->lastname;


                            $duration = days_between($course_duration->start, $course_duration->end);
                            $daysLeft =  $duration . " day(s)";

                            $hrName = Auth::user()->firstname . ' ' . Auth::user()->lastname;


                            $msg = Emailcontent::getContent('add-course');
                            $msg = str_replace('{{course}}', $course->name, $msg);
                            $msg = str_replace('{{name}}', $user_name, $msg);
                            $msg = str_replace('{{login}}', $loginUrl, $msg);
                            $msg = str_replace('{{duration}}', $daysLeft, $msg);
                            $msg = str_replace('{{hrName}}', $hrName, $msg);
                            $msg = str_replace('{{companyName}}', $company->name, $msg);
                            $mail->content = $msg;
                            $mail->template = 'company';
                            $mail->save();

                            SendEmail::dispatch($mail);
                        }
                    }
                }

                $newUniqueUsers = array_diff($newUserIds, $existingUsers);
                foreach ($newUniqueUsers as $newUserId) {
                    $groupStaff = new Group_staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $newUserId;
                    $groupStaff->save();
                }
                AssignStaffsToGroup::dispatch($getStaffJob);
            } else {
                $groupStaffJob = new Group_staff_job();
                $groupStaffJob->company_id = $company->id;
                $groupStaffJob->group_id = $group_id;
                $groupStaffJob->users = implode(', ', $newUserIds);
                $groupStaffJob->save();

                $newUserIds = $newUserIds;
                foreach ($newUserIds as $key => $userid) {
                    $groupStaff = new Group_staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $userid;
                    $groupStaff->save();
                }
                AssignStaffsToGroup::dispatch($groupStaffJob);
            }
            // return $newUserIds;


            return back()->with('success', 'Excel uploaded for processing!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function ExtractIDfromUpload($file, $company, $group_id)
    {
        if ($file->isValid()) {

            // $onboard = new Onboardgroup();
            // $path = $file->store('');
            // $onboard->filepath = public_path('images/' . $path);
            // $onboard->company_id = $company->id;
            // $onboard->group_id = $group_id;
            // $onboard->save();

            //to save excel in my local
            // $rows = Excel::toArray(new ExcelImport(), $request->file('excel'));

            //to save excel in prod
            // $rows = Excel::toArray(new ExcelImport(), $onboard->filepath);


            // Directly parse the uploaded file without storing it
            $rows = Excel::toArray([], $file);

            $userIds = [];

            if (is_array($rows[0])) {
                foreach ($rows[0] as $index => $row) {
                    if ($index === 0) continue; // Skip header row

                    $email = isset($row[0]) ? trim($row[0]) : null;

                    if ($email) {
                        $user = User::where('email', $email)
                            ->where('company_id', $company->id)
                            ->select('id')
                            ->first();

                        if ($user) {
                            $userIds[] = $user->id;
                        }
                    }
                }
            }

            return $userIds;
        }
    }
    public function department(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_page'] = 'yes';
            $this->data['pagename'] = 'department';

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['department'] = Department::where('company_id', $company->id)
                    ->orderBy('id', 'desc')
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->paginate($this->page_count);
            } else {
                $this->data['department'] = Department::where('company_id', $company->id)
                    ->orderBy('id', 'desc')
                    ->paginate($this->page_count);
            }

            if (isset($_GET['s'])) {
                $searchTerm = $_GET['s'];
                $this->data['department'] = Department::where('company_id', $company->id)
                    ->where(function ($query) use ($searchTerm) {
                        $query->where('slug', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('name', 'LIKE', "%{$searchTerm}%");
                    })
                    ->orderBy('id', 'desc')
                    ->paginate($this->page_count);
            }

            if (isset($_POST) && !empty($_POST)) {

                $slug = Str::slug($request->input('name'));

                $is_exist = Department::where('slug', $slug)
                    ->where('company_id', $company->id)
                    ->first();

                if (!is_object($is_exist)) {
                    $department = new Department();
                    $department->company_id = $company->id;
                    $department->name = $request->input('name');
                    $department->slug = $slug;
                    $department->save();

                    if ($department) {
                        session(['success' => 'Department created!']);
                        return redirect('hr/department');
                    }
                } else {
                    session(['error' => 'Department already exists!']);
                    return redirect('hr/department');
                }
            }

            $this->data['company_courses'] = Course_company::where('company_id', $company->id)
                ->has('course')
                ->has('company')
                ->get();

            return view('hr.staff.hr_department')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function saveDepartment(Request $request)
    {
        try {
            $company = $request->tenant;

            $slug = Str::slug($request->input('name'));

            $is_exist = Department::where('slug', $slug)
                ->where('company_id', $company->id)
                ->first();

            if (!is_object($is_exist)) {
                $department = new Department();
                $department->company_id = $company->id;
                $department->name = $request->input('name');
                $department->slug = $slug;
                $department->save();

                if ($department) {
                    session(['success' => 'Department created!']);
                }
            } else {
                session(['error' => 'Department already exists!']);
            }

            return redirect('hr/department');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editDepartment(Request $request)
    {
        try {

            $department = Department::find($request->input('id'));
            $department->name = $request->input('name');
            $department->slug = Str::slug($request->input('name'));
            $department->save();

            return redirect('hr/department')->with('success', 'Department edited!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function departmentStaff(Request $request, $department_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_id'] = $department_id;

            $this->data['staff'] = User::where('company_id', $company->id)
                ->where('department_id', $department_id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->whereRaw('department_id IS NULL or department_id = ?', '0')
                ->orderBy('id', 'desc')
                ->get();


            if (isset($_POST) && !empty($_POST)) {
                $user_id = $request->input('user_id');

                $user = User::find($user_id);
                $user->department_id = $department_id;
                $user->save();

                if ($user) {
                    //assign department courses to staff
                    AssignDepartmentCoursesToStaff::dispatch($user);

                    session(['success' => 'Staff added to department!']);
                    return back();
                }
            }


            return view('hr.staff.hr_department_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function removeDepartmentStaff(Request $request, $user_id)
    {
        try {

            $user = User::find($user_id);
            $user->department_id = NULL;
            $user->save();

            DisableAssignedUserDepartmentCourses::dispatch($user);

            session(['success' => 'Staff has been removed from the department']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function deleteDepartment(Request $request, $department_id)
    {
        try {

            User::where('department_id', $department_id)
                ->update(['department_id' => NULL]);

            $department = Department::find($department_id);
            $department->delete();

            //run background jobs to remove courses attached
            DeleteDepartmentCourses::dispatch($department);

            session(['success' => 'Department deleted successfully!']);
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editGroup(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;


            $group = Group::find($request->input('group_id'));
            $group->name = $request->input('group_name');
            $group->slug = Str::slug($request->input('group_name'));
            $group->save();

            session(['active_tab' => 'group']);
            return redirect('hr/staff')->with('success', 'Learning Group edited!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function groupStaff(Request $request, $group_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['group_id'] = $group_id;
            $this->data['group'] = $group = Group::find($group_id);
            if (!is_object($this->data['group'])) {
                return back()->with('error', 'group is invalid');
            }

            $this->data['allstaff'] = User::where('company_id', $company->id)->where('role_id', Role::getId('staff'))->select('firstname', 'lastname', 'staffid', 'id')->limit(30)->get();

            $staffs = Group_staff::where('group_id', $group_id)
                ->with('user');

            if ($search = $request->get('s')) {
                $staffs->whereHas('user', function ($query) use ($search) {
                    $query->whereRaw("MATCH (`firstname`,`lastname`,`email`,`staffid`) AGAINST ('" . $search . "')");
                });
            }

            $this->data['staff'] = $staffs->orderBy('id', 'desc')
                ->paginate($this->page_count);

            //add staff to group
            if (isset($_POST) && !empty($_POST)) {
                // dd($request->input('user_id'));

                $getStaffJob = Group_staff_job::where('company_id', $company->id)->where('group_id', $group_id)->first();

                if (is_object($getStaffJob)) {

                    $existingUsers = explode(', ', $getStaffJob->users);
                    $newUserIds = $request->input('user_id');
                    if (!is_array($newUserIds)) {
                        $newUserIds = [$newUserIds];
                    }
                    $updatedUsers = array_unique(array_merge($existingUsers, $newUserIds));
                    $getStaffJob->users = implode(', ', $updatedUsers);

                    $getStaffJob->save();

                    // Adding new users to the existing courses 

                    $courseIds = Course_group::where('group_id', $group_id)->pluck('course_id')->toArray();
                    foreach ($courseIds as $course_id) {
                        //check if duration has been set for course
                        $course_duration = Course_duration::where('company_id', $company->id)
                            ->where('course_id', $course_id)
                            ->orderBy('id', 'desc')
                            ->first();


                        if (!is_object($course_duration)) {
                            return redirect('hr/staff')->with('error', 'Please set a duration for this course, before assigning');
                        }

                        do {
                            $reference = "cus" . $course_id . time();
                            $is_exist = Course_user::where('reference', $reference)->first();
                        } while (!is_null($is_exist));


                        foreach ($newUserIds as $user_id) {
                            $course = Course::find($course_id);
                            $is_exist = Course_user::where('user_id', $user_id)
                                ->where('course_id', $course_id)
                                ->where('company_id', $company->id)
                                ->whereNull('visible')
                                ->first();

                            if (is_object($is_exist)) {
                                continue;
                            }

                            $staff = User::find($user_id);

                            $course_user = new Course_user();
                            $course_user->user_id = $user_id;
                            $course_user->course_id = $course_id;
                            $course_user->reference = $reference;
                            $course_user->assigned_date = date('Y-m-d H:i:s');
                            $course_user->status_id = Status::getId('not-started');
                            $course_user->company_id = $company->id;
                            $course_user->course_duration_id = $course_duration->id;
                            $course_user->course_mode_id = CourseMode::getId('assigned');
                            $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                            $course_user->department_id = $staff->department_id;
                            $course_user->save();


                            $email_notification = Email_notification::getId('assign-course');
                            $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

                            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                            if ($company->url != "") {
                                $loginUrl = $company->url . '/login';
                            }

                            if ($course_user) {
                                //send email
                                $mail = new Mail;
                                $mail->subject = 'Learning Group Course Assignment';
                                $mail->to = $staff->email;
                                $mail->user_id = $staff->id;
                                $mail->company_id = $company->id;
                                $mail->email_notification_id = $email_notification_id;
                                $user_name =  $staff->firstname . ' ' . $staff->lastname;


                                $duration = days_between($course_duration->start, $course_duration->end);
                                $daysLeft =  $duration . " day(s)";

                                $hrName = Auth::user()->firstname . ' ' . Auth::user()->lastname;


                                $msg = Emailcontent::getContent('add-course');
                                $msg = str_replace('{{course}}', $course->name, $msg);
                                $msg = str_replace('{{name}}', $user_name, $msg);
                                $msg = str_replace('{{login}}', $loginUrl, $msg);
                                $msg = str_replace('{{duration}}', $daysLeft, $msg);
                                $msg = str_replace('{{hrName}}', $hrName, $msg);
                                $msg = str_replace('{{companyName}}', $company->name, $msg);
                                $mail->content = $msg;
                                $mail->template = 'company';
                                $mail->save();

                                SendEmail::dispatch($mail);
                            }
                        }
                    }

                    $newUniqueUsers = array_diff($newUserIds, $existingUsers);
                    foreach ($newUniqueUsers as $newUserId) {
                        $groupStaff = new Group_staff();
                        $groupStaff->group_id = $group_id;
                        $groupStaff->user_id = $newUserId;
                        $groupStaff->save();
                    }
                    AssignStaffsToGroup::dispatch($getStaffJob);
                } else {
                    $groupStaffJob = new Group_staff_job();
                    $groupStaffJob->company_id = $company->id;
                    $groupStaffJob->group_id = $group_id;
                    $groupStaffJob->users = implode(', ', $request->input('user_id'));
                    $groupStaffJob->save();

                    $groupUsers = $request->input('user_id');
                    foreach ($groupUsers as $key => $userid) {
                        $groupStaff = new Group_staff();
                        $groupStaff->group_id = $group_id;
                        $groupStaff->user_id = $userid;
                        $groupStaff->save();
                    }
                    AssignStaffsToGroup::dispatch($groupStaffJob);
                }





                return back()->with('success', 'Staff added to group');
            }


            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function StaffSort(Request $request)
    {
        $this->data['company'] = $company = $request->tenant;
        $term = $request->input('q');

        $staff = User::where('company_id', $company->id)
            ->where('firstname', 'like', "%{$term}%")
            ->orWhere('lastname', 'like', "%{$term}%")
            ->orWhere('staffid', 'like', "%{$term}%")
            ->limit(20)
            ->get(['id', 'firstname', 'lastname', 'staffid']);

        return response()->json($staff);
    }

    public function assignCourseToGroup(Request $request, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['allstaff'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('hr'))
                ->select('firstname', 'lastname', 'staffid', "email", 'id')
                ->get();

            $this->data['staff'] = Group_staff::where('group_id', $group_id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);

            //add staff to group
            if (isset($_POST) && !empty($_POST)) {
                $user_id = $request->input('user_id');
                $is_exist = Group_staff::where('group_id', $group_id)->where('user_id', $user_id)->first();

                if (!is_object($is_exist)) {
                    $groupStaff = new Group_staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $user_id;
                    $groupStaff->save();

                    if ($groupStaff) {
                        session(['success' => 'Staff added to group']);
                        return back();
                    }
                }
            }

            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignCourseToGroupRaw(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $group_id = $request->input('assign_course_to_staff_group_id');
            $group_id = $request->input('group_id');

            $is_exist = Course_group::where('group_id', $group_id)
                ->where('course_id', $course_id)
                ->first();

            if (!is_object($is_exist)) {

                //check if duration has been set for course
                $course_duration = Course_duration::where('company_id', $company->id)
                    ->where('course_id', $course_id)
                    ->orderBy('id', 'desc')
                    ->first();


                if (!is_object($course_duration)) {
                    return redirect('hr/staff')->with('error', 'Please set a duration for this course, before assigning');
                }

                $course_group = new Course_group();
                $course_group->company_id = $company->id;
                $course_group->group_id = $group_id;
                $course_group->course_id = $course_id;
                $course_group->save();

                if ($course_group) {

                    //adding users in the course to course users table
                    do {
                        $reference = "cus" . $course_id . time();
                        $is_exist = Course_user::where('reference', $reference)->first();
                    } while (!is_null($is_exist));

                    $assignedCount = 0;
                    $group_staff = Group_staff_job::where('company_id', $company->id)
                        ->where('group_id', $group_id)
                        ->orderBy('id', 'desc')
                        ->first();

                    // $All_course_user =  explode(', ', $group_staff->users);
                    // foreach ($All_course_user as $user_id) {
                    //     $course = Course::find($course_id);

                    //     $is_exist = Course_user::where('user_id', $user_id)
                    //         ->where('course_id', $course_id)
                    //         ->where('company_id', $company->id)
                    //         // ->whereNull('visible')
                    //         ->first();

                    //     if (is_object($is_exist)) {

                    //         continue;
                    //     }


                    //     $staff = User::find($user_id);
                    //     $course_user = new Course_user();
                    //     $course_user->user_id = $user_id;
                    //     $course_user->course_id = $course_id;
                    //     $course_user->reference = $reference;
                    //     $course_user->assigned_date = now();
                    //     $course_user->status_id = Status::getId('not-started');
                    //     $course_user->company_id = $company->id;
                    //     $course_user->course_duration_id = $course_duration->id;
                    //     $course_user->course_mode_id = CourseMode::getId('assigned');
                    //     $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                    //     $course_user->department_id = $staff->department_id ?? null;
                    //     $course_user->save();

                    // }



                    // dd("Outside loop");

                    //add to  company activity log
                    $company_log = new CompanyActivityLog();
                    $company_log->company_id = $company->id;
                    $company_log->action = "Assigned course to group";
                    $company_log->save();
                    // dd($company_log);
                    AssignCourseToGroup::dispatch($course_group);
                    session(['success' => 'Course assigned to group!']);
                    return back();
                } else {
                    session(['error' => 'Unable to assign course!']);
                }
            } else {
                session(['error' => 'Course assigned already!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignCourseToDepartment(Request $request)
    {
        try {
            $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $department_id = $request->input('ass_dept_id');

            //check if course has been assigned to department previously
            $isCourseExist = Course_department::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->where('department_id', $department_id)
                ->first();

            if (is_object($isCourseExist)) {
                return back()->with('error', 'Course already assigned to department!');
            }



            $course_department = new Course_department();
            $course_department->company_id = $company->id;
            $course_department->course_id = $course_id;
            $course_department->department_id = $department_id;
            $course_department->save();

            AssignCoursesToDepartment::dispatch($course_department);

            //add to  company activity log
            $company_log = new CompanyActivityLog();
            $company_log->company_id = $company->id;
            $company_log->action = "Assigned course to department";
            $company_log->save();

            return back()->with('success', 'Course assigned to department successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignCourseToSubsidiary(Request $request)
    {
        try {
            $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $subsidiary_id = $request->input('ass_dept_id');

            $course_subsidiary = new Course_subsidiary();
            $course_subsidiary->company_id = $company->id;
            $course_subsidiary->course_id = $course_id;
            $course_subsidiary->subsidiary_id = $subsidiary_id;
            $course_subsidiary->save();

            AssignCoursesToSubsidiary::dispatch($course_subsidiary);

            //add to  company activity log
            $company_log = new CompanyActivityLog();
            $company_log->company_id = $company->id;
            $company_log->action = "Assigned course to subsidiary";
            $company_log->save();


            return back()->with('success', 'Course assigned to subsidiary successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignCourseToDivision(Request $request)
    {
        try {
            $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $division_id = $request->input('ass_dept_id');

            $course_division = new Course_division();
            $course_division->company_id = $company->id;
            $course_division->course_id = $course_id;
            $course_division->division_id = $division_id;
            $course_division->save();

            AssignCoursesToDivision::dispatch($course_division);

            //add to  company activity log
            $company_log = new CompanyActivityLog();
            $company_log->company_id = $company->id;
            $company_log->action = "Assigned course to division";
            $company_log->save();
            return back()->with('success', 'Course assigned to division successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function assignStaffGroupRaw(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $group_id = $request->input('group_id');
            $user_id = $request->input('assign_staff_to_group_id');
            $is_exist = Group_staff::where('user_id', $user_id)
                ->where('group_id', $group_id)
                ->first();

            if (is_object($is_exist)) {
                session(['error' => 'Staff already attached to group!']);
                return back();
            }


            $group_staff = new Group_staff();
            $group_staff->group_id = $group_id;
            $group_staff->user_id = $user_id;
            $group_staff->save();

            if ($group_staff) {
                //re-assign all courses assigned group to user
                session(['success' => 'Staff added to group']);
            } else {
                session(['error' => 'Unable to add staff to group!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function disableStaff(Request $request, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $user = User::find($user_id);

            if (is_object($user)) {
                $user->status_id = Status::getId('inactive');
                $user->save();
                session(['success' => 'Staff disabled!']);
            } else {
                session(['error' => 'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function enableStaff(Request $request, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $user = User::find($user_id);

            if (is_object($user)) {
                $user->status_id = Status::getId('active');
                $user->save();
                session(['success' => 'Staff Activated successfully!']);
            } else {
                session(['error' => 'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function deleteGroup(Request $request, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if (is_object($group)) {
                //                $group->status_id = Status::getId('inactive');
                //                $group->save();

                DisableAssignedGroupCourses::dispatch($group);

                //delete
                $group->delete();

                session(['success' => 'Group Deleted!']);
            } else {
                session(['error' => 'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function disableGroup(Request $request, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if (is_object($group)) {
                $group->status_id = Status::getId('inactive');
                $group->save();

                DisableAssignedGroupCourses::dispatch($group);

                session(['success' => 'Group disabled!']);
            } else {
                session(['error' => 'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function enableGroup(Request $request, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if (is_object($group)) {
                $group->status_id = Status::getId('active');
                $group->save();

                EnableAssignedGroupCourses::dispatch($group);
                session(['success' => 'Group Activated successfully!']);
            } else {
                session(['error' => 'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
