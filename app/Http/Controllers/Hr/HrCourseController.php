<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Import\ExcelImport;
use App\Jobs\AssignCourseToAllStaff;
use App\Jobs\InitReassignOrUnAssignCourseMaxUser;
use App\Jobs\SendEmail;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyActivityLog;
use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_company;
use App\Models\Course_duration;
use App\Models\Course_request;
use App\Models\Course_type;
use App\Models\Course_user;
use App\Models\Course_user_scormlog;
use App\Models\Course_view;
use App\Models\CourseAssignHistory;
use App\Models\CourseMode;
use App\Models\Department;
use App\Models\Division;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Learning_path;
use App\Models\Learning_path_course;
use App\Models\Learning_path_duration;
use App\Models\Learning_path_level;
use App\Models\Learning_path_staff;
use App\Models\Mail;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz_result;
use App\Models\Role;
use App\Models\Scorm_type;
use App\Models\Status;
use App\Models\Topic;
use App\Models\Resource;
use App\Models\Subsidiary;
use App\Models\UploadStaff;
use App\Models\Videotype;
use App\User;
use App\Actions\CourseAssignment;
use App\Jobs\AssignStaffToCourseViaEmailUpload;
use App\Jobs\InitAssignMaxUserToCourse;

use Illuminate\Support\Facades\Storage;

use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Cache;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use ZipArchive;

class HrCourseController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $page_count = 20;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['m'] = setRow($this->page_count);
        $this->data['n'] = setRow($this->page_count);
        $this->data['pagename'] = 'courses';
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $courses = Course_company::where('company_id', $company->id)
                ->has('course')
                ->has('company');

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $courses->whereBetween('created_at', [$fromDate, $toDate]);
            }

            if (isset($_GET['cid'])) {
                if (!empty($_GET['cid'])) {
                    $courses->whereHas('course', function ($q) {
                        $q->where('category_id', $_GET['cid']);
                    });
                }
            }

            $this->data['courses'] = $courses->groupBy('course_id')->orderBy('id', 'desc')->get();


            $learning_paths = Learning_path::where('company_id', $company->id);
            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $learning_paths->whereBetween('created_at', [$fromDate, $toDate]);
            }
            $this->data['learning_paths'] = $learning_paths->get();


            $categories = Category::where('group', 'course');
            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $categories->whereBetween('created_at', [$fromDate, $toDate]);
            }
            $this->data['categories'] = $categories->get();


            $this->data['all_staffs'] = User::where('company_id', $company->id)->where('role_id', Role::getId('hr'))->get();
            $this->data['course_page'] = 'yes';
            $this->data['set_course_duration'] = 'yes';

            return view('hr.course.hr_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningpath(Request $request)
    {
        $this->data['pagename'] = 'learningpath';
        try {

            $this->data['company'] = $company = $request->tenant;

            //            $courses = Course_company::where('company_id', $company->id)
            //                ->has('course')
            //                ->has('company');

            //            if (isset($_GET['sd']) && isset($_GET['ed'])) {
            //                $fromDate = $_GET['sd'];
            //                $toDate = $_GET['ed'];
            //                if (!empty($_GET['sd']) && !empty($_GET['ed']))
            //                    $courses->whereBetween('created_at', [$fromDate, $toDate]);
            //            }
            //
            //            if (isset($_GET['cid'])) {
            //                if (!empty($_GET['cid'])) {
            //                    $courses->whereHas('course', function ($q) {
            //                        $q->where('category_id', $_GET['cid']);
            //                    });
            //                }
            //            }

            //            $this->data['courses'] = $courses->groupBy('course_id')
            //                ->orderBy('id', 'desc')
            //                ->get();


            $learning_paths = Learning_path::where('company_id', $company->id);
            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $learning_paths->whereBetween('created_at', [$fromDate, $toDate]);
            }

            if (isset($_GET['pname'])) {
                $search = $_GET['pname'];
                $learning_paths->whereRaw("MATCH (`name`) AGAINST ('" . $search . "')");
            }

            $this->data['learning_paths'] = $learning_paths->get();

            $categories = Category::where('group', 'course');
            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $categories->whereBetween('created_at', [$fromDate, $toDate]);
            }
            $this->data['categories'] = $categories->get();


            //            $this->data['all_staffs'] = User::where('company_id', $company->id)
            //                ->where('role_id', Role::getId('hr'))
            //                ->get();
            //
            //            $this->data['course_page'] = 'yes';
            //            $this->data['set_course_duration'] = 'yes';

            return view('hr.course.hr_learning_path')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function hrWorkflow(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;
            $this->data['history'] = CourseAssignHistory::where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);

            return view('hr.course.hr_course_workflow')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function libraryCourses(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['library_courses'] = Course::whereNull('company_id')
                ->paginate($this->page_count);

            $this->data['learning_paths'] = Learning_path::where('company_id', $company->id)->paginate($this->page_count);
            $this->data['categories'] = Category::where('company_id', $company->id)
                ->where('group', 'course')
                ->paginate($this->page_count);

            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('hr'))
                ->get();

            return view('hr.course.hr_library_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathCoursesView(Request $request, $slug)
    {
        try {

            $validator = Validator::make(['slug' => $slug], [
                'slug' => 'required|exists:learning_path,slug',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(" | ", $validator->messages()->all()));
            }
            $completedStatusId = Status::getId('completed');
            $userId = Auth::id();
            $this->data['learning_path'] = $learning_path = Learning_path::where('slug', $slug)->first();

            // dd($userId, $this->data['learning_path']);

            $this->data['levels'] = Learning_path_level::where('learning_path_id', $learning_path->id)
                ->orderByRaw('CAST(name AS UNSIGNED) ASC')
                ->get();

            $plucklevels = Learning_path_level::where('learning_path_id', $learning_path->id)
                ->orderBy('name', 'asc')
                ->pluck('id');

            $this->data['compeleted_courses'] = Course_user::where('learning_path_id', $learning_path->id)
                ->whereIn('learning_path_level_id', $plucklevels)  // Filter by the level IDs from the learning path
                ->where('status_id', $completedStatusId) // Assuming this is the status ID for completed courses
                ->where('user_id', $userId)
                ->pluck('course_id') // Assuming `course_id` is the field for the completed course ID
                ->toArray();
            // dd($this->data['compeleted_courses']);

            $this->data['allowedStatusIDs'] = array();

            $notStartedID = Status::getId(config('status.NotStarted'));
            $inProgressID = Status::getId(config('status.InProgress'));

            array_push($this->data['allowedStatusIDs'], $notStartedID);
            array_push($this->data['allowedStatusIDs'], $inProgressID);

            $this->data['company'] = $company = $request->tenant;

            // dd("got here");
            return view('hr.course.hr_staff_learningpath_courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function staffCourses(Request $request, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['staff'] = User::find($user_id);

            $this->data['course_staff'] = 'yes';

            $type_self_id = Course_assignment_type::getId('self-enrollment');
            $type_department_id = Course_assignment_type::getId('department');
            $type_group_id = Course_assignment_type::getId('group');
            $type_allstaff_id = Course_assignment_type::getId('all-staff');
            $type_staff_id = Course_assignment_type::getId('staff');


            $uncompletedID = Status::getId('uncompleted');
            $completedID = Status::getId('completed');
            $inProgressID = Status::getId('in-progress');
            $requestedID = CourseMode::getId('requested');


            // $this->data['requested_course'] = Course_request::where('user_id', $user_id)
            //     ->where('company_id', $company->id)
            //     ->whereNull('status_id')
            //     ->get();

            $this->data['requested_course'] = Course_request::where('user_id', $user_id)
                ->whereNull('status_id')
                ->with('course')
                ->orderBy('id', 'desc')
                ->get();

            $this->data['assigned_paths'] = Learning_path_staff::where('user_id', $user_id)
                ->with('learningPath', 'learningDuration')
                ->get();


            // $this->data['assigned_course'] = Course_user::where('user_id', $user_id)
            //     ->has('course')
            //     ->has('duration')
            //     ->has('user')
            //     ->where('company_id', $company->id)
            //     ->whereIn(
            //         'course_assignment_type_id',
            //         [$type_department_id, $type_group_id, $type_allstaff_id, $type_staff_id]
            //     )
            //     ->paginate($this->page_count);


            $this->data['assigned_course'] = Course_user::where('user_id', $user_id)->where('learning_path_id', null)
                ->has('course')
                ->has('duration')
                ->has('user')
                ->where(function ($query) {
                    $query->where('course_mode_id', NULL)
                        ->orWhere('course_mode_id', '!=', CourseMode::getId('requested'));
                })
                ->whereIn(
                    'course_assignment_type_id',
                    [$type_department_id, $type_group_id, $type_allstaff_id, $type_staff_id]
                )
                ->where('status_id', '!=', $uncompletedID)
                ->where('status_id', '!=', $completedID)
                ->where('status_id', '!=', $inProgressID)
                ->orderBy('id', 'desc')
                ->whereNull('visible')
                ->paginate($this->page_count);
            // dd($this->data['assigned_course']);s

            $this->data['selfenrolled_course'] = Course_user::where('user_id', $user_id)
                ->where('company_id', $company->id)
                ->where('course_assignment_type_id', $type_self_id)
                ->paginate($this->page_count);


            $this->data['completed_course'] = Course_user::where('user_id', $user_id)
                ->where('company_id', $company->id)
                ->where('status_id', Status::getId('completed', 'course'))
                ->with('course')
                ->whereNull('visible')
                ->paginate($this->page_count);

            //            Log::notice(Course_user::where('user_id',$user_id)
            //                ->where('company_id',$company->id)
            //                ->where('status_id',Status::getId('completed','course'))
            //                ->with('course')
            //                ->whereNull('visible')->toSql());

            $this->data['uncompleted_course'] = Course_user::where('user_id', $user_id)
                ->where('company_id', $company->id)
                ->whereIn('status_id', [
                    Status::getId('uncompleted', 'course'),
                    Status::getId('failed', 'course'),
                ])
                ->with('course')
                ->whereNull('visible')
                ->paginate($this->page_count);




            //            Log::notice(Course_user::where('user_id',$user_id)
            //                ->where('company_id',$company->id)
            //                ->where('status_id',Status::getId('uncompleted','course'))
            //                ->with('course')
            //                ->whereNull('visible')->toSql());

            return view('hr.course.hr_staff_courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function courseRequests(Request $request)
    {
        $this->data['pagename'] = 'requests';

        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['course_staff'] = 'yes';

            $this->data['courses'] = Course_request::where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->whereNull('status_id')
                ->get();


            return view('hr.course.hr_course_requests')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function add(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['add_course'] = 'yes';

            $this->data['save_url'] = 'hr/course/save';

            $this->data['category'] = Category::where('group', 'course')
                ->where('company_id', $company->id)
                ->get();

            return view('hr.course.hr_course_add')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addScormView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['add_course'] = 'yes';

            $this->data['save_url'] = 'hr/course/addscorm';

            $this->data['scorm_type'] = Scorm_type::all();
            $this->data['category'] = Category::where('group', 'course')
                ->where('company_id', $company->id)
                ->get();

            return view('hr.course.hr_course_addscorm')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function changeScormFile(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);


            if (isset($_POST) && !empty($_POST)) {

                $zippath = '';

                $slug = Str::slug($course->name);

                if ($request->hasFile('zipfile')) {

                    if ($request->file('zipfile')->isValid()) {

                        $deleteZipPath = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug . '.zip';

                        $deleteFolderPath = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;

                        //   print_r($deleteZipPath, $deleteFolderPath);
                        if (is_file($deleteZipPath)) {
                            // print_r("deleting zip file");
                            shell_exec("rm $deleteZipPath");
                        }

                        if (is_dir($deleteFolderPath)) {
                            // print_r("deleting folder");
                            shell_exec("rm -rf $deleteFolderPath");
                        }


                        //                        dd("check");

                        $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');


                        $zip = new ZipArchive;
                        $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                        chmod($zip_file, 0777);
                        $zip->open($zip_file);



                        $xml_exist = false;
                        for ($i = 0; $i < $zip->numFiles; $i++) {
                            $stat = $zip->statIndex($i);
                            if (basename($stat['name']) == 'imsmanifest.xml') {
                                $xml_exist = true;
                            }
                        }


                        if ($xml_exist == false) {
                            //delete zip folder
                            unlink($deleteZipPath);
                            return back()->with('error', 'zip file is not a valid scorm package');
                        }





                        $zip = new ZipArchive;
                        $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                        if ($zip->open($zip_file) === TRUE) {
                            $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                            $zip->extractTo($unzip_path);
                            $zip->close();
                        }
                    }
                }


                return redirect('hr/courses')->with('success', 'scorm file is replaced successfully!');
            }


            return view('hr.course.hr_course_changescorm')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    //post method
    public function addScorm(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $slug = Str::slug($request->input('name'));
            $is_exist = Course::where('slug', $slug)->first();
            $scormType = Scorm_type::where('id', $request->input('scorm_type_id'))->first();

            $course = new Course();

            $zippath = '';


            if ($request->hasFile('zipfile')) {

                if ($request->file('zipfile')->isValid()) {
                    $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');
                    $course->zippath = 'scorm_zip/' . $zippath;

                    $zip = new ZipArchive;
                    $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                    chmod($zip_file, 0777);
                    $zip->open($zip_file);

                    $xml_exist = false;
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $stat = $zip->statIndex($i);
                        if (basename($stat['name']) == 'imsmanifest.xml') {
                            $xml_exist = true;
                        }
                    }


                    if ($xml_exist == false) {
                        //delete zip folder
                        unlink($zippath);
                        return back()->with('error', 'zip file is not a valid scorm package');
                    }
                }
            }

            $course->name = $request->input('name');
            $course->slug = $slug;
            $course->course_type_id = Course_type::getId('scorm');
            $course->scorm_type_id = $request->input('scorm_type_id');
            $course->company_id = $company->id;
            $course->category_id = $request->input('category_id');
            $course->synopsis = $request->input('synopsis');
            $course->description = $request->input('description');
            $course->retake = $request->input('retake');
            $course->duration = $request->input('duration');
            //            $course->quiz_attempt = $request->input('quiz_attempt');
            $course->passmark = $request->input('passmark');
            $course->staff_enrollment = $request->input('staff_enrollment');
            $course->video_hours = $request->input('course_length');


            if ($request->hasFile('image')) {
                if ($request->file('image')->isValid()) {
                    $path = $request->file('image')->store('');
                    $course->image = 'images/' . $path;
                }
            }

            $course->save();

            if ($course) {

                $zip = new ZipArchive;
                $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                if ($zip->open($zip_file) === TRUE) {
                    $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                    $zip->extractTo($unzip_path);
                    $zip->close();
                }


                //add quiz record
                $quiz = new Quiz();
                $quiz->course_id = $course->id;
                $quiz->name = 'Quiz: ' . $course->name;
                $quiz->save();

                //add to course company
                $course_company = new Course_company();
                $course_company->company_id = $company->id;
                $course_company->course_id = $course->id;
                $course_company->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Added a course";
                $company_log->save();

                //check if scorm is a module
                if ($scormType->slug == "module") {
                    $module = new Module();
                    $module->course_id = $course->id;
                    $module->name = $request->input('name');
                    $module->slug = $slug;
                    $module->position = 1;
                    $module->zippath = 'scorm_zip/' . $zippath;
                    $module->save();
                }


                return redirect('hr/courses')->with('success', 'course added successfully!');
            } else {
                return redirect('hr/course/addscorm')->with('error', 'Unable to add course');
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function saveCourse(Request $request)
    {
        try {
            $company = $request->tenant;

            //add company
            $slug = Str::slug($request->input('name'));
            $is_exist = Course::where('slug', $slug)->first();

            if (!is_object($is_exist)) {

                $course = new Course();
                $course->name = $request->input('name');
                $course->company_id = $company->id;
                $course->slug = $slug;
                $course->course_type_id = Course_type::getId('non-scorm');
                $course->category_id = $request->input('category_id');
                $course->synopsis = $request->input('synopsis');
                $course->description = $request->input('description');
                $course->retake = $request->input('retake');
                //                    $course->duration = $request->input('duration');
                $course->quiz_attempt = $request->input('quiz_attempt');
                $course->passmark = $request->input('passmark');
                $course->staff_enrollment = $request->input('staff_enrollment');
                $course->video_hours = $request->input('course_length');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $course->image = 'images/' . $path;
                    }
                }

                $course->save();

                if ($course) {
                    //add to course company

                    $course_company = new Course_company();
                    $course_company->company_id = $company->id;
                    $course_company->course_id = $course->id;
                    $course_company->save();

                    //add to  company activity log
                    $company_log = new CompanyActivityLog();
                    $company_log->company_id = $company->id;
                    $company_log->action = "Added a course";
                    $company_log->save();

                    session(['success' => 'Add Course Modules']);
                    return redirect('hr/course/modules/' . $course->id);
                } else {
                    session(['error' => 'Unable to add course']);
                    return redirect('course/add');
                }
            } else {
                session(['error' => 'Course already exists']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignments(Request $request, $course_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['history'] = CourseAssignHistory::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->orderBy('id', 'desc')
                //                ->whereBetween('created_at',[$fromDate, $toDate])
                ->paginate($this->page_count);


            return view('hr.course.hr_course_workflow')->with($this->data);
        } catch (\Exception $e) {
            dd($e);
            throw new PageException($e);
        }
    }


    public function assignmentStaff(Request $request, $reference)
    {
        try {
            $this->data['company'] = $company = $request->tenant;


            $records = Course_user::where('reference', $reference)
                ->where('company_id', $company->id)
                ->whereNull('visible');

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $records->whereBetween('created_at', [$_GET['sd'], $_GET['ed']]);
            }


            $staffs = $records->has('user')->get();



            $courseStaffs = array();
            for ($i = 0; $i < count($staffs); $i++) {
                $item = $staffs[$i];

                if (is_object($item->user)) {
                    $array['i'] = $i + 1;
                    $array['id'] = $item->id;
                    $array['staffid'] = $item->user->staffid;
                    $array['user_name'] = $item->user->firstname . ' ' . $item->user->lastname;
                    $array['department'] = is_object($item->user->department) ? $item->user->department->name : '';
                    $array['gender'] = is_object($item->user->gender) ? $item->user->gender->name : '';
                    $array['duration'] = is_object($item->duration) ? $item->duration->duration : 0;
                    $array['created_at'] = $item->created_at;

                    $array['aggregate_score'] = $item->score;
                    $array['status'] = is_object($item->status) ? $item->status->name : '';
                    $array['status_id'] = $item->status_id;
                }

                if (isset($_GET['score']) && !empty($_GET['score'])) {
                    $filterScore = $_GET['score'];

                    if ($filterScore == 0) {
                        if ($array['aggregate_score'] == 0) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 1) {
                        if ($array['aggregate_score'] >= 1 && $array['aggregate_score'] <= 49) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 2) {
                        if ($array['aggregate_score'] >= 50 && $array['aggregate_score'] <= 59) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 3) {
                        if ($array['aggregate_score'] >= 60 && $array['aggregate_score'] <= 69) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 4) {
                        if ($array['aggregate_score'] >= 70 && $array['aggregate_score'] <= 79) {
                            array_push($courseStaffs, $array);
                        }
                    }


                    if ($filterScore == 5) {
                        if ($array['aggregate_score'] >= 80 && $array['aggregate_score'] <= 100) {
                            array_push($courseStaffs, $array);
                        }
                    }
                } else {
                    array_push($courseStaffs, $array);
                }
            }

            $this->data['courseStaffs'] = $courseStaffs;

            //    dd($courseStaffs);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->select('firstname', 'lastname', 'staffid', 'subsidiary_id', 'email')
                ->get();

            //            $this->data['course_id'] = $course_id;
            $this->data['completed_status_id'] = Status::getId('completed');
            $this->data['incomplete_status_id'] = Status::getId('uncompleted');

            //            $this->data['course'] = Course::find($course_id);
            $this->data['course_staffs_page'] = 'yes';
            $this->data['today'] = date('Y-m-d');
            //            $this->data['exportUrl'] = url('hr/export/course/staff/'.$course_id);


            return view('hr.course.hr_course_workflow_staffs')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }




    public function setDuration(Request $request, $course_id)
    {
        try {
            $company = $request->tenant;

            //get previous duration
            $this->data['previous_duration'] =  Course_duration::where('company_id', $company->id)
                ->where('course_id', $course_id)->latest()->first();



            if (isset($_POST) && !empty($_POST)) {

                $startdate = Carbon::parse($request->input('start'));
                $enddate = Carbon::parse($request->input('end'));

                if (($startdate->isPast()) || ($enddate->isPast())) {
                    return back()->with('error', 'Date is in the past!, Please use a future date');
                }


                $courseDuration = new Course_duration();

                $courseDuration->company_id = $company->id;
                $courseDuration->course_id = $course_id;
                $courseDuration->start = $request->input('start');
                $courseDuration->end = $request->input('end');
                $courseDuration->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Updated course duration for" . $course_id;
                $company_log->save();

                return redirect('hr/courses')->with('success', 'course duration set');
            }



            return view('hr.course.set_duration')->with($this->data);
        } catch (\Exception $e) {
            //            dd($e);
            throw new PageException($e);
        }
    }

    public function LpsetDuration(Request $request, $lp_id)
    {
        try {
            $company = $request->tenant;

            //get previous duration
            $this->data['previous_duration'] =  Learning_path_duration::where('company_id', $company->id)
                ->where('learning_path_id', $lp_id)->latest()->first();



            if (isset($_POST) && !empty($_POST)) {

                $startdate = Carbon::parse($request->input('start'));
                $enddate = Carbon::parse($request->input('end'));

                if (($startdate->isPast()) || ($enddate->isPast())) {
                    return back()->with('error', 'Date is in the past!, Please use a future date');
                }


                $lpDuration = new Learning_path_duration();

                $lpDuration->company_id = $company->id;
                $lpDuration->learning_path_id = $lp_id;
                $lpDuration->start = $request->input('start');
                $lpDuration->end = $request->input('end');
                $lpDuration->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Updated Learning path duration for" . $lp_id;
                $company_log->save();

                return redirect('hr/courses')->with('success', 'Learning path duration set');
            }



            return view('hr.course.learningpath_set_duration')->with($this->data);
        } catch (\Exception $e) {
            //            dd($e);
            throw new PageException($e);
        }
    }

    public function setEditDuration(Request $request, $courseAssignHistory_id)
    {
        try {
            $company = $request->tenant;

            //get course duration
            $this->data['courseAssignHistory'] = $courseAssignHistory = CourseAssignHistory::find($courseAssignHistory_id);
            if (!is_object($courseAssignHistory)) {
                return back()->with('error', 'Record not found');
            }

            $this->data['courseDuration'] = $courseDuration = Course_duration::find($courseAssignHistory->course_duration_id);

            if (isset($_POST) && !empty($_POST)) {

                //check if start and end date is in the past
                $startdate = Carbon::parse($request->input('start'));
                $enddate = Carbon::parse($request->input('end'));

                if (($startdate->isPast()) || ($enddate->isPast())) {
                    return back()->with('error', 'Date is in the past!, Please use a future date');
                }
                $courseDuration->start = $request->input('start');
                $courseDuration->end = $request->input('end');
                $courseDuration->save();

                //edit
                $courseAssignHistory->duration_start = $request->input('start');
                $courseAssignHistory->duration_end = $request->input('end');
                $courseAssignHistory->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Course duration edited";
                $company_log->save();
                return back();

                return redirect('hr/workflow')->with('success', 'new course duration set');
            }



            return view('hr.course.set_duration')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editScorm(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['add_course'] = 'yes';
            $this->data['course'] = $course = Course::find($course_id);

            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return redirect('hr/courses');
            }

            $this->data['category'] = Category::where('group', 'course')
                ->where('company_id', $company->id)
                ->get();

            if (isset($_POST) && !empty($_POST)) {

                //add company
                $course->name = $request->input('name');
                $course->category_id = $request->input('category_id');
                $course->synopsis = $request->input('synopsis');
                $course->description = $request->input('description');
                $course->retake = $request->input('retake');
                $course->duration = $request->input('duration');
                $course->quiz_attempt = $request->input('quiz_attempt');
                $course->passmark = $request->input('passmark');
                $course->staff_enrollment = $request->input('staff_enrollment');
                $course->video_hours = $request->input('course_length');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $course->image = 'images/' . $path;
                    }
                }

                $course->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Scorm course updated  successfully";
                $company_log->save();

                if ($course) {
                    session(['success' => 'Course editted successfully!']);
                    return redirect('hr/courses');
                } else {
                    session(['error' => 'Unable to edit course']);
                    return redirect('hr/course/edit/' . $course_id);
                }
            }

            return view('hr.course.hr_course_edit')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function edit(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['add_course'] = 'yes';
            $this->data['course'] = $course = Course::find($course_id);

            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return redirect('hr/courses');
            }

            $this->data['category'] = Category::where('group', 'course')
                ->where('company_id', $company->id)
                ->get();

            if (isset($_POST) && !empty($_POST)) {

                //add company
                $course->name = $request->input('name');
                $course->category_id = $request->input('category_id');
                $course->synopsis = $request->input('synopsis');
                $course->description = $request->input('description');
                $course->retake = $request->input('retake');
                $course->duration = $request->input('duration');
                $course->quiz_attempt = $request->input('quiz_attempt');
                $course->passmark = $request->input('passmark');
                $course->staff_enrollment = $request->input('staff_enrollment');
                $course->video_hours = $request->input('course_length');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $course->image = 'images/' . $path;
                    }
                }

                $course->save();

                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $company->id;
                $company_log->action = "Course updated ";
                $company_log->save();

                if ($course) {
                    session(['success' => 'Course editted successfully!']);
                    return redirect('hr/courses');
                } else {
                    session(['error' => 'Unable to edit course']);
                    return redirect('hr/course/edit/' . $course_id);
                }
            }

            return view('hr.course.hr_course_edit')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function detail(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);

            //check if course has been bought
            $courseBought = Course_company::where('course_id', $course_id)
                ->where('company_id', $company->id)
                ->first();

            $this->data['bought_course'] = false;


            if (is_object($courseBought)) {
                $this->data['bought_course'] = true;
            }

            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return redirect('hr/courses');
            }

            return view('hr.course.hr_course_detail')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function processPurchase(Request $request, $course_id)
    {
        try {

            $course = Course::find($course_id);
            $company = $request->tenant;
            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return redirect('hr/courses');
            }

            if (is_null($course->cost) || $course->cost == 0) {

                //assign course to company
                $assign = new Course_company();
                $assign->company_id = $company->id;
                $assign->license_count = $request->input('license_count');
                $assign->course_id = $course_id;
                $assign->save();

                return redirect('hr/courses')->with('success', 'Course added successfully!');
            }

            $cost = $course->cost * $request->input('license_count');

            session([
                'course_cost' => $cost,
                'license_count' => $request->input('license_count'),
                'success' => 'Add or select a card to continue..'
            ]);

            return redirect('hr/course/buy/cards/' . $course_id);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function preview(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;
            $baseDomain = url('/') . '/';


            $this->data['course'] = $course = Course::find($course_id);
            $this->data['course_id'] = $course->id;
            if (!is_object($course)) {
                return redirect('hr/courses')->with('error', 'Course does not exist!');
            }

            $this->data['modules'] = $course->modules;

            $this->data['preview_page'] = 'yes';

            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            $this->data['comment_page'] = 'yes';

            //check for course type
            $course_type = $course->course_type;

            if (is_object($course_type)) {
                if ($course_type->slug == 'scorm') {
                    return redirect('hr/scormcourse/preview/' . $course->id);
                }
            }

            //get first course module
            $module = $course->modules()->orderBy('position', 'asc')->first();


            if (is_object($module)) {
                if (is_object($module->topics)) {
                    //get first module's topic
                    $topic = $module->topics()->first();

                    //get topic's primary content
                    $primary_content = $topic->pryResource;

                    if (is_object($primary_content)) {
                        $this->data['primary_content'] = $primary_content->content;
                        if (is_object($primary_content->category)) {
                            if ($primary_content->category->slug == 'text') {
                                $this->data['primary_content'] = $baseDomain . $primary_content->content;
                            }
                        }
                    } else {
                        $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                    }
                    $this->data['can_download'] =  $primary_content->enable_download;
                } else {
                    $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                }
            } else {
                session(['error' => 'Course has no modules yet']);
                return redirect('hr/course/detail/' . $course_id);
            }

            // dd($this->data['primary_content']);

            return view('hr.course.hrCoursePreview')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function scormPreview(Request $request, $id)
    {
        try {


            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;
            $baseDomain = url('/') . '/';
            $this->data['course'] = $course = Course::where('id', $id)->with('scorm_type')->with('type')->first();
            $this->data['session'] = 'uc_' . Auth::id() . time();
            $this->data['scormlog_url'] = url('api/savescormlms');

            //get retake count
            if (!is_object($course)) {
                return back()->with('error', 'Course does not exist!');
            }

            //determine course type
            if (!is_object($course->type)) {
                return back()->with('error', 'Invalid Course type');
            }



            if ($course->type->slug != "scorm") {
                return redirect("hr/courses")->with('error', 'unknown scorm type');
            }
            //
            if (!is_object($course->scorm_type)) {
                return redirect("hr/courses")->with('error', 'unknown scorm type.');
            }
            //
            //get course modules
            $this->data['module_page'] = false;
            if ($course->scorm_type->slug == "module") {
                $this->data['module_page'] = true;
            }

            $this->data['modules'] = Module::where('course_id', $course->id)->get();

            $this->data['course_id'] = $course->id;
            $this->data['module_id'] = null;

            if (isset($_GET['m'])) {
                $module = Module::where('slug', $_GET['m'])->where('course_id', $course->id)->first();

                $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $module->slug . '/index_lms.html?v=' . time();
                $this->data['course_name'] = $module->name;
                $this->data['module_id'] =  $module->id;
                $this->data['created_at'] = $module->created_at;
            } else {

                $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $course->slug . '/index_lms.html?v=' . time();
                $this->data['course_name'] = $course->name;
                $this->data['created_at'] = $course->created_at;
            }


            $this->data['preview_page'] = 'yes';
            $this->data['scorm_page'] = 'yes';
            $this->data['course_user_id'] = 0;
            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            return view('staff.course.scormCoursePreview')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function takeScormCoursePreview(Request $request, $course_user_id, $slug)
    {
        try {


            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;

            $user_id = Auth::id();
            $baseDomain = 'https://' . $company->domain . '.davtonlms.com/';
            if ($company->url != "") {
                $baseDomain = $company->url . "/";
            }


            $this->data['session'] = 'uc_' . Auth::id() . time();
            $this->data['scormlog_url'] = url('api/savescormlms');

            $course_user = Course_user::where('id', $course_user_id)
                ->where('user_id', $user_id)
                ->first();

            //            if(!is_object($course_user)){
            //                return redirect("hr/course")->with('error','Invalid course selected!');
            //            }

            $this->data['course'] = $course = $course_user->course;

            //get course duration
            $courseDuration = Course_duration::where('course_id', $course->id)->where('company_id', $company->id)->latest()->first();

            if (is_object($courseDuration)) {
                $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));
                $courseEndDate = date("Y-m-d", strtotime($courseDuration->end));
                $today = date("Y-m-d");

                if ($courseStartDate > $today) {
                    return redirect("hr/course")->with('error', 'Course not active yet!');
                }

                if ($courseEndDate < $today) {
                    return redirect("hr/course")->with('error', 'Course duration has expired!');
                }
            }


            //get retake count
            if (!is_object($course)) {
                return redirect("hr/course")->with('error', 'Course does not exist!');
            }

            //determine course type
            if (!is_object($course->type)) {
                return redirect("hr/course")->with('error', 'Invalid Course type');
            }

            if ($course->type->slug != "scorm") {
                return redirect("sf/course/play/" . $course->slug);
            }


            if (!is_object($course->scorm_type)) {
                return redirect("hr/course")->with('error', 'unknown scorm type');
            }


            if (!is_object($course_user)) {
                return redirect("hr/course")->with('error', 'Course not yet assigned to you');
            }



            //get number of views
            $view_count = Course_view::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->where('course_user_id', $course_user->id)
                ->count();

            if ($view_count == 0) {
                $course_user->progress_bar = 25;
                $course_user->status_id = Status::getId('in-progress');
                $course_user->start_date = date('Y-m-d H:i:s');
                $course_user->save();
            }


            //get course modules
            $this->data['module_page'] = false;
            if ($course->scorm_type->slug == "module") {
                $this->data['module_page'] = true;
            }

            $this->data['modules'] = Module::where('course_id', $course->id)->get();

            $this->data['course_id'] = $course->id;
            $this->data['module_id'] = null;

            if (isset($_GET['m'])) {
                $module = Module::where('slug', $_GET['m'])->where('course_id', $course->id)->first();

                if (!is_object($module)) {
                    return redirect('hr/course/playscorm/' . $course->slug)->with('error', 'Module not found');
                }

                $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $module->slug . '/index_lms.html?v=' . time();
                $this->data['course_name'] = $module->name;
                $this->data['module_id'] =  $module->id;
                $this->data['created_at'] = $module->created_at;
            } else {

                $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $course->slug . '/index_lms.html?v=' . time();
                $this->data['course_name'] = $course->name;
                $this->data['created_at'] = $course->created_at;
            }


            //log course view
            //            $course_view = new Course_view();
            //            $course_view->user_id = Auth::id();
            //            $course_view->course_id = $course->id;
            //            $course_view->course_user_id = $course_user->id;
            //            $course_view->save();


            $this->data['preview_page'] = 'yes';
            $this->data['scorm_page'] = 'yes';
            $this->data['course_user_id'] = $course_user->id;

            $user_scormlog = Course_user_scormlog::where('course_user_id', $course_user->id)->orderBy('id', 'DESC')->first();

            if (is_object($user_scormlog)) {
                $this->data['previous_state'] = json_decode($user_scormlog->log, true);
            }



            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            return view('staff.course.take_scorm_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function quizzes(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Quizzes';
            $this->data['company'] = $company = $request->tenant;

            //check if user can edit
            $course = Course::find($course_id);

            $this->data['canEdit'] = false;
            if ($course->company_id == $company->id) {
                $this->data['canEdit'] = true;
            }

            $this->data['course_id'] = $course_id;
            $this->data['quiz'] = Quiz::where('course_id', $course_id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);
            if (!is_object($this->data['quiz'])) {
                session(['error' => 'Course does not exist!']);
                return redirect('hr/courses');
            }

            return view('hr.course.hr_course_quiz')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addQuiz(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Quizzes';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['modules'] = $course->modules;

            return view('hr.course.hr_course_addquiz')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addBatchQuiz(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Quizzes';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['modules'] = $course->modules;

            return view('hr.course.hr_course_addBatchQuiz')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function uploadBatchQuiz(Request $request, $course_id)
    {
        try {

            $company = $request->tenant;
            //            $course = Course::find($course_id);

            $quiz = new Quiz();
            $quiz->course_id = $course_id;

            if ($request->input('section') == 'course') {
                $course = Course::find($course_id);
                $quiz->name = "Quiz: " . $course->name;
            } else {
                //quiz is a module
                $module = Module::find($request->input('section'));
                $quiz->module_id = $request->input('section');
                $quiz->name = "Module Quiz: " . $module->name;
            }

            $quiz->duration = $request->input('duration') ?? 0;
            $quiz->save();
            $quiz_id = $quiz->id;


            if ($request->hasFile('excel')) {

                $rows = Excel::toArray(new ExcelImport(), request()->file('excel'));

                //                dd($rows[0]);
                if (is_array($rows[0])) {
                    $i = 0;
                    foreach ($rows[0] as $item) {
                        # code...
                        if ($i > 0) {

                            $questionString = $item[1];
                            $option_a = $item[2];
                            $option_b  = $item[3];
                            $option_c = $item[4];
                            $option_d = $item[5];
                            $answer = $item[6];

                            if (!is_null($questionString)) {
                                //add question
                                $question = new Question();
                                $question->quiz_id = $quiz_id;
                                $question->question = $questionString;
                                $question->save();

                                //save the options
                                $inputdata = [
                                    [
                                        'question_id' => $question->id,
                                        'key' => 'option_a',
                                        'value' => $option_a,
                                        'created_at' => date('Y-m-d h:i:s'),
                                        'updated_at' => date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id' => $question->id,
                                        'key' => 'option_b',
                                        'value' => $option_b,
                                        'created_at' => date('Y-m-d h:i:s'),
                                        'updated_at' => date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id' => $question->id,
                                        'key' => 'option_c',
                                        'value' => $option_c,
                                        'created_at' => date('Y-m-d h:i:s'),
                                        'updated_at' => date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id' => $question->id,
                                        'key' => 'option_d',
                                        'value' => $option_d,
                                        'created_at' => date('Y-m-d h:i:s'),
                                        'updated_at' => date('Y-m-d h:i:s'),
                                    ],

                                ];


                                Option::insert($inputdata);

                                switch (strtolower($answer)) {
                                    case "a":
                                        $correct_option = Option::where('question_id', $question->id)
                                            ->where('key', 'option_a')->first();
                                        break;

                                    case "b":
                                        $correct_option = Option::where('question_id', $question->id)
                                            ->where('key', 'option_b')->first();
                                        break;

                                    case "c":
                                        $correct_option = Option::where('question_id', $question->id)
                                            ->where('key', 'option_c')->first();
                                        break;

                                    case "d":
                                        $correct_option = Option::where('question_id', $question->id)
                                            ->where('key', 'option_d')->first();
                                        break;
                                }

                                if (is_object($correct_option)) {
                                    $question->option_id = $correct_option->id;
                                    $question->save();
                                }
                            }
                        }

                        $i++;
                    }

                    return redirect('hr/course/quizzes/' . $course_id)->with('success', 'quiz saved');
                }
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function saveQuiz(Request $request, $course_id)
    {
        try {
            $company = $request->tenant;

            $course = Course::find($course_id);
            $course->modules;

            if (isset($_GET['qid'])) {
                $quiz_id = $_GET['qid'];
            } else {

                $quiz = new Quiz();
                $quiz->course_id = $course_id;

                if ($request->input('section') == 'course') {
                    $quiz->name = "Quiz: " . $course->name;
                } else {
                    //quiz is a module
                    $module = Module::find($request->input('section'));
                    $quiz->module_id = $request->input('section');
                    $quiz->name = "Module Quiz: " . $module->name;
                }

                $quiz->duration = $request->input('duration') ?? 0;
                $quiz->save();
                $quiz_id = $quiz->id;
            }

            //add question
            $question = new Question();
            $question->quiz_id = $quiz_id;
            $question->question = $request->input('question');
            $question->save();

            //save the options
            $inputdata = [
                [
                    'question_id' => $question->id,
                    'key' => 'option_a',
                    'value' => $request->input('option_a'),
                    'created_at' => date('Y-m-d h:i:s'),
                    'updated_at' => date('Y-m-d h:i:s'),
                ],

                [
                    'question_id' => $question->id,
                    'key' => 'option_b',
                    'value' => $request->input('option_b'),
                    'created_at' => date('Y-m-d h:i:s'),
                    'updated_at' => date('Y-m-d h:i:s'),
                ],

                [
                    'question_id' => $question->id,
                    'key' => 'option_c',
                    'value' => $request->input('option_c'),
                    'created_at' => date('Y-m-d h:i:s'),
                    'updated_at' => date('Y-m-d h:i:s'),
                ],

                [
                    'question_id' => $question->id,
                    'key' => 'option_d',
                    'value' => $request->input('option_d'),
                    'created_at' => date('Y-m-d h:i:s'),
                    'updated_at' => date('Y-m-d h:i:s'),
                ],

            ];

            Option::insert($inputdata);

            //update question with correct option
            $correct_option = Option::where('question_id', $question->id)
                ->where('key', $request->input('correct_option'))
                ->first();

            if (is_object($correct_option)) {
                $question->option_id = $correct_option->id;
                $question->save();
            }

            return redirect('hr/course/addquiz/' . $course_id . '?qid=' . $quiz_id)->with('success', 'Question saved, add more');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editQuiz(Request $request, $quiz_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            if (isset($_POST) && !empty($_POST)) {
                $quiz = Quiz::find($quiz_id);
                $quiz->duration = $request->input('duration') ?? 0;
                $quiz->save();

                return redirect('hr/course/quizzes/' . $quiz->course_id)->with('success', 'Duration saved');
            }

            return view('hr.course.hr_course_editquiz')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function modules(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['modules'] = Module::where('course_id', $course_id)->paginate($this->page_count);
            $this->data['course'] = $course = Course::find($course_id);

            $this->data['davtonCourse'] = false;
            if ($course->company_id != $company->id) {
                $this->data['davtonCourse'] = true;
            }

            $this->data['course_id'] = $course->id;

            $this->data['scorm_module'] = false;
            $this->data['module_page'] = 'yes';

            if (is_object($course->scorm_type)) {
                if ($course->scorm_type->slug == 'module') {
                    $this->data['scorm_module'] = true;
                }
            }

            return view('hr.course.hr_course_modules')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addModule(Request $request, $course_id)
    {
        try {

            $course = Course::find($course_id);


            $slug = Str::slug($request->input('name')) . time();

            $scorm_zip = '';

            if (is_object($course->scorm_type)) {
                if ($course->scorm_type->slug == 'module') {
                    if ($request->hasFile('zipfile')) {

                        if ($request->file('zipfile')->isValid()) {
                            $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');
                            $scorm_zip = 'scorm_zip/' . $zippath;



                            $zip = new ZipArchive;
                            $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                            chmod($zip_file, 0777);
                            $zip->open($zip_file);

                            $xml_exist = false;
                            for ($i = 0; $i < $zip->numFiles; $i++) {
                                $stat = $zip->statIndex($i);
                                if (basename($stat['name']) == 'imsmanifest.xml') {
                                    $xml_exist = true;
                                }
                            }

                            if ($xml_exist == false) {
                                //delete zip folder
                                unlink($zippath);
                                return back()->with('error', 'zip file is not a valid scorm package');
                            }

                            $zip = new ZipArchive;
                            $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                            if ($zip->open($zip_file) === TRUE) {
                                $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                                $zip->extractTo($unzip_path);
                                $zip->close();
                            }
                        }
                    }
                }
            }

            $module = new Module();
            $module->course_id = $course_id;
            $module->name = $request->input('name');
            $module->slug = $slug;
            $module->position = $request->input('position');
            $module->zippath = $scorm_zip;
            $module->save();

            if ($module) {

                if (is_object($course->scorm_type)) {
                    if ($course->scorm_type->slug == 'module') {
                        //add quiz record
                        $quiz = new Quiz();
                        $quiz->course_id = $course->id;
                        $quiz->module_id = $course->id;
                        $quiz->name = 'Module Quiz: ' . $course->name;
                        $quiz->save();
                    }
                }

                session(['success' => 'Module added']);
                //add to  company activity log
                $company_log = new CompanyActivityLog();
                $company_log->company_id = $course->company->id;
                $company_log->action = "Module Added successfully";
                $company_log->save();
                return back();
            }
            //            }

            //            return view('hr.course.hr_course_modules')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editModule(Request $request)
    {
        try {

            $module = Module::find($request->input('id'));

            $module->name = $request->input('name');
            $module->save();

            return back()->with('success', 'Module edited');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function topics(Request $request, $module_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;



            $this->data['topics'] = Topic::where('module_id', $module_id)->paginate($this->page_count);
            $this->data['module'] = $module = Module::find($module_id);
            $this->data['course_id'] = $module->course_id;
            $course = Course::find($module->course_id);
            $this->data['module_id'] = $module_id;
            $this->data['topic_page'] = 'yes';

            $this->data['davtonCourse'] = false;
            if ($course->company_id != $company->id) {
                $this->data['davtonCourse'] = true;
            }

            if (isset($_POST) && !empty($_POST)) {
                $topic = new Topic();
                $topic->course_id = $module->course_id;
                $topic->module_id = $module->id;
                $topic->name = $request->input('name');
                $topic->slug = Str::slug($request->input('name'));
                $topic->position = $request->input('position');
                $topic->save();

                if ($topic) {
                    session(['success' => 'Topic added']);
                    return back();
                }
            }

            return view('hr.course.hr_course_topics')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editTopic(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $topic = Topic::find($request->input('id'));
            $topic->name = $request->input('name');
            $topic->position = $request->input('position');
            $topic->slug = Str::slug($request->input('name'));
            $topic->save();

            return back()->with('success', 'update successful');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function resources(Request $request, $topic_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['resources'] = Resource::where('topic_id', $topic_id)
                ->with('category')
                ->get();


            $this->data['topic'] = $topic = Topic::find($topic_id);
            $this->data['topic_id'] = $topic_id;
            $this->data['module_id'] = $topic->module_id;
            $this->data['videotype'] = Videotype::all();
            $this->data['add_resource'] = 'yes';

            $course = $topic->course;
            $this->data['davtonCourse'] = false;
            if ($course->company_id != $company->id) {
                $this->data['davtonCourse'] = true;
            }

            if (isset($_POST) && !empty($_POST)) {

                //check if there is an existing resource
                $existResource = Resource::where('course_id', $topic->course_id)
                    ->where('module_id', $topic->module_id)
                    ->where('topic_id', $topic->id)
                    ->first();

                if (is_object($existResource)) {
                    $primary_content = $request->input('primary_content');

                    //check if primary content exists
                    $pryExist = Resource::where('course_id', $topic->course_id)
                        ->where('module_id', $topic->module_id)
                        ->where('topic_id', $topic->id)
                        ->where('primary', 1)
                        ->first();

                    if (is_object($pryExist)) {
                        $primary_content = null;
                    }
                } else {

                    $primary_content = 1;
                }

                $resource = new Resource();
                $resource->user_id = Auth::id();
                $resource->company_id = $company->id;
                $resource->course_id = $topic->course_id;
                $resource->module_id = $topic->module_id;
                $resource->topic_id = $topic->id;
                $resource->primary = $primary_content;
                $resource->enable_download = $request->input('disable_download') ?? 1;
                $resource->name = $request->input('name');
                $resource->slug = Str::slug($request->input('name'));

                if ($request->hasFile('scorm_file')) {
                    if ($request->file('scorm_file')->isValid()) {
                        $path = $request->file('scorm_file')->store('');

                        $cat_id = Category::getId('scorm');

                        $category_id = is_null($cat_id) ? 0 : $cat_id;
                        $resource->category_id = $category_id;
                        $resource->content = 'images/' . $path;
                        $resource->save();
                    }
                }

                if ($request->hasFile('document_file')) {
                    if ($request->file('document_file')->isValid()) {
                        $path = $request->file('document_file')->store('');

                        $cat_id = Category::getId('text');

                        $category_id = is_null($cat_id) ? 0 : $cat_id;

                        $resource->category_id = $category_id;
                        $resource->content = 'images/' . $path;
                        $resource->save();
                    }
                }

                $video_content = $request->input('videotype_slug');

                if (!is_null($video_content)) {
                    $cat_id = Category::getId('video');
                    $videotype = Videotype::where('slug', $request->input('videotype_slug'))->first();

                    $category_id = is_int($cat_id) ? $cat_id : 0;
                    $videotype_id = is_object($videotype) ? $videotype->id : 0;

                    $resource->videotype_id = $videotype_id;
                    $resource->category_id = $category_id;
                    $resource->content = $request->input('content');
                    $resource->save();
                }

                if ($resource) {
                    session(['success' => 'Resource added to topic']);
                    return back();
                }
            }

            return view('hr.course.hr_topics_resources')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function enableDownload(Request $request, $resource_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $resource = Resource::find($resource_id);
            if (is_object($resource)) {
                $resource->enable_download = ($resource->enable_download == 1) ? 2 : 1;
                $resource->save();
            }

            return back()->with('success', 'Resource updated');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function setPrimary(Request $request, $resource_id)
    {
        try {

            $company = $request->tenant;

            $resource = Resource::find($resource_id);

            $resource->primary = 1;
            $resource->save();


            //update other resources under topic to be primary null
            Resource::where('course_id', $resource->course_id)
                ->where('module_id', $resource->module_id)
                ->where('topic_id', $resource->topic_id)
                ->where('id', '!=', $resource->id)
                ->update(['primary' => null]);

            return back()->with('success', 'content set to primary');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addCategory(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $category = new Category();
            $category->company_id = $company->id;
            $category->name = $request->input('category');
            $category->slug = Str::slug($request->input('category'));
            $category->group = 'course';
            $category->save();

            if ($category) {
                session(['success' => 'Category saved!']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editCategory(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $category = Category::find($request->input('id'));
            $category->name = $request->input('name');
            $category->slug = Str::slug($request->input('name'));
            $category->group = 'course';
            $category->save();

            return back()->with('success', 'Category saved!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function staff(Request $request, $course_id)
    {

        try {
            $this->data['company'] = $company = $request->tenant;
            $searchTerm = $request->get('s');


            $records = Course_user::where('course_id', $course_id)
                ->where('company_id', $company->id)
                ->whereNull('visible');

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                if (!empty($_GET['sd']) && !empty($_GET['ed']))
                    $records->whereBetween('created_at', [$_GET['sd'], $_GET['ed']]);
            }


            $staffs = $records->with('user')->whereHas('user', function ($query) use ($searchTerm) {
                if ($searchTerm) $query->whereRaw("MATCH (`firstname`,`lastname`,`email`,`staffid`) AGAINST ('" . $searchTerm . "')");
            })->get();


            // dd($staffs);
            $courseStaffs = array();
            for ($i = 0; $i < count($staffs); $i++) {
                $item = $staffs[$i];

                if (is_object($item->user)) {
                    $array['i'] = $i + 1;
                    $array['id'] = $item->id;
                    $array['staffid'] = $item->user->staffid;
                    $array['user_name'] = $item->user->firstname . ' ' . $item->user->lastname;
                    $array['department'] = is_object($item->user->department) ? $item->user->department->name : '';
                    $array['gender'] = is_object($item->user->gender) ? $item->user->gender->name : '';
                    $array['duration'] = is_object($item->duration) ? $item->duration->duration : 0;
                    $array['created_at'] = $item->created_at;

                    $array['aggregate_score'] = $item->score;
                    $array['status'] = is_object($item->status) ? $item->status->name : '';
                    $array['status_id'] = $item->status_id;
                }

                if (isset($_GET['score']) && !empty($_GET['score'])) {
                    $filterScore = $_GET['score'];

                    // if ($filterScore == 0) {
                    //     if ($array['aggregate_score'] == 0) {
                    //         array_push($courseStaffs, $array);
                    //     }
                    // }

                    if ($filterScore == 1) {
                        if ($array['aggregate_score'] >= 0 && $array['aggregate_score'] <= 49) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 2) {
                        if ($array['aggregate_score'] >= 50 && $array['aggregate_score'] <= 59) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 3) {
                        if ($array['aggregate_score'] >= 60 && $array['aggregate_score'] <= 69) {
                            array_push($courseStaffs, $array);
                        }
                    }

                    if ($filterScore == 4) {
                        if ($array['aggregate_score'] >= 70 && $array['aggregate_score'] <= 79) {
                            array_push($courseStaffs, $array);
                        }
                    }


                    if ($filterScore == 5) {
                        if ($array['aggregate_score'] >= 80 && $array['aggregate_score'] <= 100) {
                            array_push($courseStaffs, $array);
                        }
                    }
                } else {
                    array_push($courseStaffs, $array);
                }
            }

            $this->data['courseStaffs'] = $courseStaffs;


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->select('firstname', 'lastname', 'staffid', 'id')
                ->limit(30)
                ->get();

            $this->data['course_id'] = $course_id;
            $this->data['completed_status_id'] = Status::getId('completed');
            $this->data['incomplete_status_id'] = Status::getId('uncompleted');
            $this->data['course'] = Course::find($course_id);
            $this->data['course_staffs_page'] = 'yes';
            $this->data['today'] = date('Y-m-d');
            $this->data['exportUrl'] = url('hr/export/course/staff/' . $course_id);


            $this->data['pagetitle'] = "";
            return view('hr.course.hr_course_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffCourse(Request $request, $course_id)
    {

        // dd($request->all());

        try {
            $this->data['company'] = $company = $request->tenant;

            //check if duration has been set for course
            $course_duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->orderBy('id', 'desc')
                ->first();


            if (!is_object($course_duration)) {
                return redirect('hr/courses')->with('error', 'Please set a duration for this course, before assigning');
            }

            $userIds = $request->input('user_id');
            if (!is_array($userIds)) {
                return back()->with('error', 'operation denied');
            }

            $assignedCount = 0;

            do {
                $reference = "cus" . $course_id . time();
                $is_exist = Course_user::where('reference', $reference)->first();
            } while (!is_null($is_exist));

            foreach ($userIds as $user_id) {

                $course = Course::find($course_id);
                $is_exist = Course_user::where('user_id', $user_id)
                    ->where('course_id', $course_id)
                    ->where('company_id', $company->id)
                    ->whereNull('visible')
                    ->first();

                // dd($is_exist);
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

                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/sf/course';
                if ($company->url != "") {
                    $loginUrl = $company->url . '/sf/courses';
                }
                // $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                // if ($company->url != "") {
                //     $loginUrl = $company->url . '/login';
                // }


                if ($course_user) {

                    //send email
                    $mail = new Mail;
                    $mail->subject = 'Course Assignment';
                    $mail->to = $staff->email;
                    $mail->user_id = $staff->id;
                    $mail->company_id = $company->id;
                    $mail->email_notification_id = $email_notification_id;
                    $user_name =  $staff->firstname . ' ' . $staff->lastname;

                    //                    $daysLeft = $course_duration->duration. " day(s)";

                    // $duration = days_between($course_duration->start, $course_duration->end);
                    // $daysLeft =  $duration . " day(s)";

                    $daysLeft = days_difference($course_duration->start, $course_duration->end);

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
                $assignedCount++;
            }

            $course_assign = new CourseAssignHistory();
            $startDate = date('Y-m-d H:i:s', strtotime($course_duration->start));
            $endDate = date('Y-m-d H:i:s', strtotime($course_duration->end));
            $course_assign->SaveAssignment($course_id, $company->id, $course_duration->id, $assignedCount, $startDate, $endDate, 'staff', $reference);

            //add to  company activity log
            $company_log = new CompanyActivityLog();
            $company_log->company_id = $company->id;
            $company_log->action = "Assigned course to multiple staffs";
            $company_log->save();

            // return back();


            return back()->with('success', 'operation successful');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            throw new PageException($e);
        }
    }

    public function assignMaxStaffToCourseViaEmailAsync(int $courseId, Request $request)
    {
        $validator = Validator::make($request->all(), [
            "excel" => 'required|mimes:xlsx,xls'
        ]);

        if ($validator->fails()) {
            $message = $validator->messages()->first();
            return redirect("hr/course/staff/$courseId")->with('error', $message);
        }

        try {
            $company = $request->tenant;

            $course_duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $courseId)
                ->orderBy('id', 'desc')
                ->first();

            if (!$course_duration) {
                return redirect("hr/course/staff/$courseId")->with('error', "Please set a duration for this course, before assigning");
            }

            // Store file
            $file = $request->file('excel');
            $filename = uniqid('excel_', true) . '.' . $file->getClientOriginalExtension();
            $storedPath = $file->storeAs('temp_uploads', $filename);

            if (!$storedPath) {
                return back()->withErrors(['excel' => 'File upload failed.']);
            }

            $absolutePath = Storage::path($storedPath);


            $rows = Excel::toArray(new ExcelImport(), $absolutePath);
            $rows = $rows[0] ?? [];

            if (empty($rows)) {
                return redirect("hr/course/staff/$courseId")->withErrors(['excel' => 'Excel file is empty or not readable.']);
            }

            // Remove header row
            array_shift($rows);

            // $jobs = collect($rows)->map(function ($row, $index)  use ($company, $courseId) {
            //     $email = trim($row[0]);
            //     if (empty($email)) return null;
            //     return new AssignStaffToCourseViaEmailUpload($company, $courseId, $email, $index + 1);
            // })->filter()->toArray();

            // $batch = Bus::batch($jobs)->then(function (Batch $batch) {})
            $batch = Bus::batch([
                new InitAssignMaxUserToCourse($rows, $company, $courseId)
            ])->then(function (Batch $batch) {})
                ->finally(function (Batch $batch) use ($storedPath) {
                    Storage::delete($storedPath);
                })->allowFailures()->dispatch();



            return  redirect("hr/course/staff/$courseId")->with([
                'success' => 'Operation is running in the background.',
                'batchId' => $batch->id,
                'progress' => $batch->progress(),
                'status' => $batch->status,
            ]);
        } catch (\Throwable $e) {
            throw new PageException($e);
        }
    }

    public function reAssignStaffCourse(Request $request, $course_user_id)
    {
        try {

            $this->data['url'] = "/hr/reassign/course_user/" . $course_user_id;


            if (isset($_POST) && !empty($_POST)) {

                $startDateTimestamp = strtotime($request->start);
                $startDateFormat = date('Y-m-d H:i:s', $startDateTimestamp);

                $endDateTimestamp = strtotime($request->end);
                $endDateFormat = date('Y-m-d H:i:s', $endDateTimestamp);


                $this->data['company'] = $company = $request->tenant;

                $oldCourseUser = Course_user::find($course_user_id);

                if (!is_object($oldCourseUser)) {
                    return back()->with('error', 'invalid record');
                }

                // dd($oldCourseUser);

                $courseDuration = new Course_duration();

                $courseDuration->company_id = $company->id;
                $courseDuration->course_id = $oldCourseUser->course_id;
                $courseDuration->start = $startDateFormat;
                $courseDuration->end = $endDateFormat;
                $courseDuration->save();



                do {
                    $reference = "cus" . $oldCourseUser->course_id . time();
                    $is_exist = Course_user::where('reference', $reference)->first();
                } while (!is_null($is_exist));


                $oldCourseUser->reference = $reference;
                $oldCourseUser->status_id = Status::getId('not-started');
                $oldCourseUser->course_mode_id = CourseMode::getId('assigned');
                $oldCourseUser->course_duration_id = $courseDuration->id;
                $oldCourseUser->course_assignment_type_id = Course_assignment_type::getId('staff');
                $oldCourseUser->score = null;
                // $oldCourseUser->passmark = null;
                $oldCourseUser->progress_bar = null;
                $oldCourseUser->save();

                // redoing this part to just update the old course user no need to create new one
                // $course_user = new Course_user();
                // $course_user->user_id = $oldCourseUser->user_id;
                // $course_user->course_id = $oldCourseUser->course_id;
                // $course_user->reference = $reference;
                // $course_user->assigned_date = date('Y-m-d');
                // $course_user->company_id = $oldCourseUser->company_id;
                // $course_user->status_id = Status::getId('not-started');
                // $course_user->course_mode_id = CourseMode::getId('assigned');
                // $course_user->course_duration_id = $courseDuration->id;
                // $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                // $course_user->department_id = $oldCourseUser->department_id;
                // $course_user->save();

                $course_assign = new CourseAssignHistory();
                $startDate = date('Y-m-d H:i:s', strtotime($courseDuration->start));
                $endDate = date('Y-m-d H:i:s', strtotime($courseDuration->end));
                $course_assign->SaveAssignment($oldCourseUser->course_id, $oldCourseUser->company_id, $courseDuration->id, 1, $startDate, $endDate, 'Re-Assign Staff', $reference);



                $email_notification = Email_notification::getId('assign-course');
                $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


                $staff = $oldCourseUser->user;
                $course = $oldCourseUser->course;
                // if ($course_user && is_object($staff) && is_object($course))
                if ($oldCourseUser && is_object($staff) && is_object($course)) {

                    $hrName = Auth::user()->firstname . ' ' . Auth::user()->lastname;

                    //send email
                    $mail = new Mail;
                    $mail->subject = 'Course Re-Assignment';
                    $mail->to = $staff->email;
                    $mail->user_id = $staff->id;
                    $mail->company_id = $company->id;
                    $mail->email_notification_id = $email_notification_id;
                    $user_name =  $staff->firstname . ' ' . $staff->lastname;

                    $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                    if ($company->url != "") {
                        $loginUrl = $company->url . '/login';
                    }

                    $duration = days_between($courseDuration->start, $courseDuration->end);
                    $daysLeft =  $duration . " day(s)";

                    $msg = Emailcontent::getContent('add-course');
                    $msg = str_replace('{{course}}', $course->name, $msg);
                    $msg = str_replace('{{name}}', $user_name, $msg);
                    $msg = str_replace('{{login}}', $loginUrl, $msg);
                    $msg = str_replace('{{duration}}', $daysLeft, $msg);
                    $msg = str_replace('{{hrName}}', $hrName, $msg);
                    $msg = str_replace('{{companyName}}', $company->name, $msg);
                    $mail->template = 'company';
                    $mail->content = $msg;
                    $mail->save();

                    SendEmail::dispatch($mail);

                    //add to  company activity log
                    $company_log = new CompanyActivityLog();
                    $company_log->company_id = $company->id;
                    $company_log->action = "Assigned course to multiple staffs";
                    $company_log->save();
                    // return back();
                    return redirect('hr/courses')->with('success', 're-assignment operation successful');;
                }

                //update oldcourse_user
                // $oldCourseUser->visible = 1;
                // $oldCourseUser->save();

                return redirect('hr/courses')->with('success', 're-assignment operation successful');
                // return back()->with('success', 're-assignment operation successful');
            }

            return view('hr.course.set_reassign_duration')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function unAssignStaffCourse(Request $request, $course_user_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $oldCourseUser = Course_user::find($course_user_id);

            if (!is_object($oldCourseUser)) {
                return back()->with('error', 'invalid record');
            }

            //check if duration has been set for course
            $duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $oldCourseUser->course_id)
                ->orderBy('id', 'desc')
                ->first();

            if (!is_object($duration)) {
                return back()->with('error', 'Please set a duration for this course, before assigning');
            }


            $oldCourseUser->status_id = Status::getId('uncompleted');
            $oldCourseUser->save();


            return back()->with('success', 'course unassigned from user');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function approveStaffCourseRequest(Request $request, $course_request_id)
    {
        try {
            $validator = Validator::make(['course_request_id' => $course_request_id], [
                'course_request_id' => 'required|integer|exists:course_request,id'
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",", $validator->messages()->all());
                return redirect('hr/staff')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $course_request = Course_request::find($course_request_id);


            //check if duration has been set for course
            $duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $course_request->course_id)
                ->orderBy('id', 'desc')
                ->first();

            if (!is_object($duration)) {
                return redirect('hr/courses')->with('error', 'Please set a duration for this course, before assigning');
            }



            //update $course_request
            $course_request->status_id = Status::getId('approved', 'course');
            $course_request->save();

            $is_exist = Course_user::where('user_id', $course_request->user_id)
                ->where('course_id', $course_request->course_id)
                ->where('company_id', $company->id)
                ->first();

            if (is_object($is_exist)) {
                return back()->with('error', 'Staff already attached to course!');
            }

            $staff = User::find($course_request->user_id);

            $course_user = new Course_user();
            $course_user->user_id = $course_request->user_id;
            $course_user->course_id = $course_request->course_id;
            $course_user->company_id = $company->id;
            $course_user->status_id = Status::getId('not-started');
            $course_user->course_duration_id = $duration->id;
            $course_user->assigned_date = date('Y-m-d H:i:s');
            $course_user->course_mode_id = CourseMode::getId('requested');
            $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
            $course_user->department_id = $staff->department_id;
            $course_user->save();


            //send email
            $emailContent = 'Hello ' . $course_request->user->firstname . ' ' . $course_request->user->lastname . ',<br><br>';
            $emailContent .= "Your course request has just been approved, See details below...<br><br>";
            $emailContent .= 'Course: <b>' . $course_request->course->name . '</b><br>';


            $mailer = new Mail();
            $mailer->subject = 'Course Request: Approved';
            $mailer->to = $course_request->user->email;
            $mailer->content = $emailContent;
            $mailer->company_id = $company->id;
            $mailer->save();
            SendEmail::dispatch($mailer);


            return back()->with('success', 'Staff attached to course');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function declineStaffCourseRequest(Request $request, $course_request_id)
    {
        try {
            $validator = Validator::make(['course_request_id' => $course_request_id], [
                'course_request_id' => 'required|integer|exists:course_request,id'
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",", $validator->messages()->all());
                return redirect('hr/staff')->with('error', $error_msg);
            }

            $this->data['company'] = $company = $request->tenant;

            $course_request = Course_request::find($course_request_id);


            //update $course_request
            $course_request->status_id = Status::getId('denied', 'course');
            $course_request->save();

            //send email
            $emailContent = 'Hello ' . $course_request->user->firstname . ' ' . $course_request->user->lastname . ',<br><br>';
            $emailContent .= "Your course request has been declined, See details below...<br><br>";
            $emailContent .= 'Course: <b>' . $course_request->course->name . '</b><br>';


            $mailer = new Mail();
            $mailer->subject = 'Course Request: Declined';
            $mailer->to = $course_request->user->email;
            $mailer->content = $emailContent;
            $mailer->company_id = $company->id;
            $mailer->save();
            SendEmail::dispatch($mailer);

            return back()->with('success', 'Course request declined');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffCourseRawOld(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned 
            $course_id = $request->input('course_id');

            $course = Course::find($course_id);

            //check if duration has been set for course
            $duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->orderBy('id', 'desc')
                ->first();

            if (!is_object($duration)) {
                return redirect('hr/courses')->with('error', 'Please set a duration for this course, before assigning');
            }


            $user_id = $request->input('assign_course_to_staff_id');
            $is_exist = Course_user::where('user_id', $user_id)
                ->where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->first();

            if (is_object($is_exist)) {
                return back()->with('error', 'Staff already attached to course!');
            }

            $staff = User::find($user_id);
            $staff_department_id = is_object($staff) ? $staff->department_id : 0;

            do {
                $reference = "cus" . $course_id . time();
                $is_exist = Course_user::where('reference', $reference)->first();
            } while (!is_null($is_exist));

            $course_user = new Course_user();
            $course_user->user_id = $user_id;
            $course_user->course_id = $course_id;
            $course_user->reference = $reference;
            $course_user->company_id = $company->id;
            $course_user->assigned_date = date('Y-m-d H:i:s');
            $course_user->status_id = Status::getId('not-started');
            $course_user->course_duration_id = $duration->id;
            $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
            $course_user->course_mode_id = CourseMode::getId('assigned');
            $course_user->department_id = $staff_department_id;
            $course_user->save();


            $templateMessage = Emailcontent::getContent('add-course');
            $email_notification = Email_notification::getId('assign-course');
            $email_notification_id = is_object($email_notification) ? $email_notification->id : '';
            $daysLeft = days_between($duration->start, $duration->end) . " day(s)";
            $hr = User::where('company_id', $company->id)->where('role_id', Role::getId('hr'))->first();


            if (is_object($course_user)) {

                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login?path=/sf/course';
                $hrName = $hr->firstname . ' ' . $hr->lastname;
                if ($company->url != "") {
                    $loginUrl = $company->url . '/login?path=/sf/course';
                }

                //send email
                $mail = new Mail;
                $mail->subject = 'Course Assignment';
                $mail->to = $staff->email;
                $mail->user_id = $staff->id;
                $mail->company_id = $company->id;
                $mail->email_notification_id = $email_notification_id;
                $user_name =  $staff->firstname . ' ' . $staff->lastname;

                $msg = $templateMessage;
                $msg = str_replace('{{course}}', $course->name, $msg);
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);
                $msg = str_replace('{{duration}}', $daysLeft, $msg);
                $msg = str_replace('{{hrName}}', $hrName, $msg);
                $msg = str_replace('{{companyName}}', $company->name, $msg);
                $mail->template = 'company';
                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);
            }


            $course_assign = new CourseAssignHistory();
            $startDate = date('Y-m-d H:i:s', strtotime($duration->start));
            $endDate = date('Y-m-d H:i:s', strtotime($duration->end));
            $course_assign->SaveAssignment($course_id, $company->id, $duration->id, 1, $startDate, $endDate, 'staff', $reference);


            return back()->with('success', 'Staff attached to course');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffCourseRaw(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            // Get array of course IDs
            $course_ids = $request->input('course_id', []);

            // Validate that courses were selected
            if (empty($course_ids)) {
                return back()->with('error', 'Please select at least one course');
            }

            $user_id = $request->input('assign_course_to_staff_id');
            $staff = User::find($user_id);

            if (!is_object($staff)) {
                return back()->with('error', 'Staff not found');
            }

            $staff_department_id = $staff->department_id ?? 0;

            $assigned_count = 0;
            $updated_count = 0;
            $errors = [];


            // dd($staff);

            // Loop through each selected course
            foreach ($course_ids as $course_id) {
                $course = Course::find($course_id);

                if (!is_object($course)) {
                    $errors[] = "Course ID {$course_id} not found";
                    continue;
                }

                // Check if duration has been set for course
                $duration = Course_duration::where('company_id', $company->id)
                    ->where('course_id', $course_id)
                    ->orderBy('id', 'desc')
                    ->first();

                // If no duration, create one with 3 days from now
                if (!is_object($duration)) {
                    $duration = new Course_duration();
                    $duration->company_id = $company->id;
                    $duration->course_id = $course_id;
                    $duration->start = date('Y-m-d H:i:s');
                    $duration->end = date('Y-m-d H:i:s', strtotime('+3 days'));
                    $duration->save();
                }

                // Check if user is already assigned to this course
                $course_user = Course_user::where('user_id', $user_id)
                    ->where('company_id', $company->id)
                    ->where('course_id', $course_id)
                    ->first();

                if (is_object($course_user)) {
                    // Update existing assignment
                    $course_user->assigned_date = date('Y-m-d H:i:s');
                    $course_user->status_id = Status::getId('not-started');
                    $course_user->course_duration_id = $duration->id;
                    $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                    $course_user->course_mode_id = CourseMode::getId('assigned');
                    $course_user->department_id = $staff_department_id;
                    $course_user->save();

                    $reference = $course_user->reference;
                    $updated_count++;
                } else {
                    // Create new assignment
                    do {
                        $reference = "cus" . $course_id . time() . rand(100, 999);
                        $is_exist = Course_user::where('reference', $reference)->first();
                    } while (!is_null($is_exist));

                    $course_user = new Course_user();
                    $course_user->user_id = $user_id;
                    $course_user->course_id = $course_id;
                    $course_user->reference = $reference;
                    $course_user->company_id = $company->id;
                    $course_user->assigned_date = date('Y-m-d H:i:s');
                    $course_user->status_id = Status::getId('not-started');
                    $course_user->course_duration_id = $duration->id;
                    $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                    $course_user->course_mode_id = CourseMode::getId('assigned');
                    $course_user->department_id = $staff_department_id;
                    $course_user->save();

                    $assigned_count++;
                }

                // Send email notification
                $this->sendCourseAssignmentEmail($course_user, $course, $staff, $duration, $company);

                // Save course assignment history
                $course_assign = new CourseAssignHistory();
                $startDate = date('Y-m-d H:i:s', strtotime($duration->start));
                $endDate = date('Y-m-d H:i:s', strtotime($duration->end));
                $course_assign->SaveAssignment(
                    $course_id,
                    $company->id,
                    $duration->id,
                    1,
                    $startDate,
                    $endDate,
                    'staff',
                    $reference
                );
            }

            // Build success message
            $message = '';
            if ($assigned_count > 0) {
                $message .= "{$assigned_count} course(s) assigned successfully. ";
            }
            if ($updated_count > 0) {
                $message .= "{$updated_count} existing course(s) updated. ";
            }
            if (!empty($errors)) {
                $message .= "Errors: " . implode(', ', $errors);
            }

            return back()->with('success', $message ?: 'No courses were assigned');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    // Extract email sending to a separate method for cleaner code
    private function sendCourseAssignmentEmail($course_user, $course, $staff, $duration, $company)
    {
        $templateMessage = Emailcontent::getContent('add-course');
        $email_notification = Email_notification::getId('assign-course');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';
        $daysLeft = days_between($duration->start, $duration->end) . " day(s)";
        $hr = User::where('company_id', $company->id)
            ->where('role_id', Role::getId('hr'))
            ->first();

        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login?path=/sf/course';
        $hrName = is_object($hr) ? ($hr->firstname . ' ' . $hr->lastname) : 'HR Team';

        if ($company->url != "") {
            $loginUrl = $company->url . '/login?path=/sf/course';
        }

        // Send email
        $mail = new Mail;
        $mail->subject = 'Course Assignment';
        $mail->to = $staff->email;
        $mail->user_id = $staff->id;
        $mail->company_id = $company->id;
        $mail->email_notification_id = $email_notification_id;
        $user_name = $staff->firstname . ' ' . $staff->lastname;

        $msg = $templateMessage;
        $msg = str_replace('{{course}}', $course->name, $msg);
        $msg = str_replace('{{name}}', $user_name, $msg);
        $msg = str_replace('{{login}}', $loginUrl, $msg);
        $msg = str_replace('{{duration}}', $daysLeft, $msg);
        $msg = str_replace('{{hrName}}', $hrName, $msg);
        $msg = str_replace('{{companyName}}', $company->name, $msg);
        $mail->template = 'company';
        $mail->content = $msg;
        $mail->save();

        SendEmail::dispatch($mail);
    }

    public function assignCourseToAllStaff(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if duration has been set for course
            $duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $course_id)->orderBy('id', 'desc')->first();

            if (!is_object($duration)) {
                return redirect('hr/courses')->with('error', 'Please set a duration for this course, before assigning');
            }

            AssignCourseToAllStaff::dispatch($course_id, $company->id);

            return back()->with('success', 'Course assigned to all staff!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addLearningPath(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $name = $request->input('name');
            $level_count = $request->input('level');
            $is_exist = Learning_path::where('name', $name)
                ->where('company_id', $company->id)
                ->first();

            if (is_object($is_exist)) {
                session(['error' => 'Learning path already exist!']);
                return back();
            }

            $slug = Str::slug($name);
            $path = new Learning_path();
            $path->company_id = $company->id;
            $path->name = $name;
            $path->slug = $slug;
            $path->level = $level_count;
            $path->save();

            $path->slug = $path->id . $slug;
            $path->save();

            if ($path) {
                //create learning_path_level
                for ($i = 0; $i < $level_count; $i++) {
                    $name = $i + 1;
                    $level = new Learning_path_level();
                    $level->learning_path_id = $path->id;
                    $level->name = $name;
                    $level->slug = "Level " . $name;
                    $level->save();
                }
                session(['success' => 'Learning Path created']);
            }

            return redirect('hr/learningpath/setup/' . $path->id);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editLearningPath(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $name = $request->input('name');
            $level_count = $request->input('level');

            $path = Learning_path::find($request->input('id'));
            $path->name = $name;
            //            $path->level = $level_count;  
            $path->save();


            return redirect('hr/learningpath/setup/' . $path->id)->with('success', 'Learning Path edited');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function setupLearningPath(Request $request, $learning_path_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['learning_path'] = $path = Learning_path::find($learning_path_id);
            $this->data['learning_path_level'] = $path->levels;
            $this->data['learning_courses'] = Learning_path_course::where('learning_path_id', $learning_path_id)
                ->has('learningPath')
                ->has('learningPathLevel')
                ->has('course')
                ->get();

            if ($this->data['learning_path_level']->count() == 0) {
                session(['error' => 'Learning path has no levels attached!']);
                return redirect('hr/courses');
            }

            $this->data['courses'] = Course_company::where('company_id', $company->id)
                ->has('course')
                ->get();


            //get staffs
            $staff = Learning_path_staff::where('learning_path_id', $learning_path_id)
                ->with('user')
                ->has('user')
                ->get();

            // dd($staff);

            if (isset($_POST) && !empty($_POST)) {

                $courses = $request->input('course_ids');
                $level_id = $request->input('level_id');

                $email_notification = Email_notification::getId('add-group');
                $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


                if (is_array($courses)) {
                    foreach ($courses as $course_id) {
                        //check if course exist in path
                        $is_exist = Learning_path_course::where('course_id', $course_id)
                            ->where('learning_path_level_id', $level_id)->first();

                        if (!is_object($is_exist)) {
                            $course = Course::find($course_id);

                            $courseName = "";
                            if (is_object($course)) {
                                $courseName = $course->name;
                            }

                            $level_course = new Learning_path_course();
                            $level_course->course_id = $course_id;
                            $level_course->learning_path_level_id = $level_id;
                            $level_course->learning_path_id = $learning_path_id;
                            $level_course->save();

                            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                            if ($company->url != "") {
                                $loginUrl = $company->url . '/login';
                            }


                            //send emails to all attached staffs attached to level
                            foreach ($staff as $userStaff) {
                                //send email
                                $mail = new Mail;
                                $mail->subject = 'Learning Path Course Assignment';
                                $mail->to = $userStaff->user->email;
                                $mail->company_id = $company->company_id;
                                $mail->user_id = $userStaff->user_id;
                                $mail->email_notification_id = $email_notification_id;
                                $user_name =  $userStaff->firstname . ' ' . $userStaff->lastname;

                                $msg = Emailcontent::getContent('add-path-course');
                                $msg = str_replace('{{learningPath}}', $path->name, $msg);
                                $msg = str_replace('{{userName}}', $user_name, $msg);
                                $msg = str_replace('{{courseName}}', $courseName, $msg);
                                $msg = str_replace('{{login}}', $loginUrl, $msg);

                                $mail->content = $msg;
                                $mail->save();

                                SendEmail::dispatch($mail);
                            }
                        }
                    }

                    session(['success' => 'Course assigned to level']);
                    return back();
                } else {
                    session(['error' => 'No course to assign']);
                    return back();
                }
            }

            return view('hr.course.hr_setup_learningpath')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathLevels(Request $request, $learning_path_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Learning Path Levels';
            $this->data['learning_path'] = Learning_path::find($learning_path_id);
            $this->data['learning_path_level'] = $this->data['learning_path']->levels;

            if ($this->data['learning_path_level']->count() == 0) {
                session(['error' => 'Learning path has no levels attached!']);
                return redirect('hr/courses');
            }

            return view('hr.course.hr_learningpath_levels')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function addLearningPathLevels(Request $request)
    {
        try {


            $this->data['company'] = $company = $request->tenant;


            $validator = Validator::make($request->all(), [
                'learningpath_id' => 'required|integer|exists:learning_path,id',
                'name' => 'required',
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",", $validator->messages()->all());
                return back()->with('error', $error_msg);
            }


            // Get the last level number for the learning path
            $lastLevel = Learning_path_level::where('learning_path_id', $request->learningpath_id)
                ->orderByDesc('name')  // Assuming 'name' holds the numeric value of the level
                ->first();

            // dd($lastLevel);

            $newLevelNumber = $lastLevel ? intval($lastLevel->name) + 1 : 1; // Start from 1 if no levels exist

            // Create the new level
            $newLevel = new Learning_path_level();
            $newLevel->learning_path_id = $request->learningpath_id;
            $newLevel->name = $newLevelNumber;
            $newLevel->slug = $request->name;
            $newLevel->save();

            return back()->with('success', 'New level added successfully.');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function editLearningPathLevelSlug(Request $request)
    {
        try {


            $this->data['company'] = $company = $request->tenant;

            $validator = Validator::make($request->all(), [
                'learningpathlevel_id' => 'required|integer|exists:learning_path_level,id',
                'name' => 'required',
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",", $validator->messages()->all());
                return back()->with('error', $error_msg);
            }

            // Get the learning path level
            $level = Learning_path_level::find($request->learningpathlevel_id);
            if (!$level) {
                session(['error' => 'Learning path level not found!']);
                return back();
            }

            // Update the slug
            $level->slug = $request->name;
            $level->save();

            return back()->with('success', 'Learning path level name updated successfully.');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathCourses(Request $request, $learning_path_level_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Learning Path Level Courses';
            $this->data['learning_path_level'] = Learning_path_level::find($learning_path_level_id);
            $this->data['learning_path_id'] = $this->data['learning_path_level']->learning_path_id;

            if (!is_object($this->data['learning_path_level'])) {
                session(['error' => 'Learning path has no levels attached!']);
                return redirect('hr/courses');
            }

            $this->data['courses'] = Learning_path_course::where('learning_path_level_id', $learning_path_level_id)
                ->has('learningPath')
                ->has('learningPathLevel')
                ->has('course')
                ->paginate($this->page_count);


            return view('hr.course.hr_learningpath_courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathStaff(Request $request, $learning_path_id)
    {
        try {
            $searchTerm = $request->get('s');

            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Learning Path Staffs';
            $this->data['learning_path_id'] = $learning_path_id;



            $this->data['staffs'] = User::where('role_id', Role::getId('staff'))
                ->where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->get();

            $learning_staffs = Learning_path_staff::where('learning_path_id', $learning_path_id)
                ->with('user')
                ->whereHas('user', function ($query) use ($searchTerm) {
                    if ($searchTerm) $query->whereRaw("MATCH (`firstname`,`lastname`,`email`,`staffid`) AGAINST ('" . $searchTerm . "')");
                });


            $this->data['learning_staffs'] = $learning_staffs->paginate($this->page_count);

            return view('hr.course.hr_learningpath_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffToLearningPath(Request $request, $learning_path_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $user_id = $request->input('user_id');



            // $staff = User::whereIn('id', $user_id)->get();
            // $staff = User::find($user_id);
            $learning_path = Learning_path::find($learning_path_id);

            // $is_exist = Learning_path_staff::where('user_id', $user_id)
            //     ->where('learning_path_id', $learning_path_id)
            //     ->first();

            $is_exist = Learning_path_staff::whereIn('user_id', $user_id)
                ->where('learning_path_id', $learning_path_id)
                ->first();

            $learning_path_course = Learning_path_course::where('learning_path_id', $learning_path_id)->get();

            // dd($learning_path_course);
            // dd($is_exist);
            if (is_object($is_exist)) {
                session(['error' => 'Staff already attached to learning path!']);
                return back();
            }

            $email_notification = Email_notification::getId('learning-path');
            $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


            foreach ($user_id as $key => $u_id) {
                $staff = User::find($u_id);
                $group_staff = new Learning_path_staff();
                $group_staff->company_id = $company->id;
                $group_staff->learning_path_id = $learning_path_id;
                $group_staff->user_id = $u_id;
                $group_staff->save();

                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->url != "") {
                    $loginUrl = $company->url . '/login';
                }


                if ($group_staff) {

                    foreach ($learning_path_course as $key => $l_path_c) {
                        do {
                            $reference = "cus" . $l_path_c->course_id . time();
                            $is_exist = Course_user::where('reference', $reference)->first();
                        } while (!is_null($is_exist));

                        //check if duration has been set for course
                        $course_duration = Course_duration::where('company_id', $company->id)
                            ->where('course_id', $l_path_c->course_id)
                            ->orderBy('id', 'desc')
                            ->first();

                        //assign user to course user table
                        $course_user = new Course_user();
                        $course_user->user_id = $u_id;
                        $course_user->course_id = $l_path_c->course_id;
                        $course_user->learning_path_id = $l_path_c->learning_path_id;
                        $course_user->learning_path_level_id = $l_path_c->learning_path_level_id;
                        $course_user->reference = $reference;
                        $course_user->assigned_date = date('Y-m-d H:i:s');
                        $course_user->status_id = Status::getId('not-started');
                        $course_user->company_id = $company->id;
                        $course_user->course_duration_id = $course_duration->id ?? 1;
                        $course_user->course_mode_id = CourseMode::getId('assigned');
                        $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                        $course_user->department_id = $staff->department_id;
                        // dd($course_user);
                        $course_user->save();
                    }



                    //re-assign all courses assigned group to user

                    //send email
                    $mail = new Mail;
                    $mail->subject = 'Learning Path Assignment';
                    $mail->to = $staff->email;
                    $mail->company_id = $company->id;
                    $mail->user_id = $staff->id;
                    $mail->email_notification_id = $email_notification_id;
                    $user_name =  $staff->firstname . ' ' . $staff->lastname;

                    $msg = Emailcontent::getContent('add-path');
                    $msg = str_replace('{{path}}', $learning_path->name, $msg);
                    $msg = str_replace('{{name}}', $user_name, $msg);
                    $msg = str_replace('{{login}}', $loginUrl, $msg);
                    $mail->content = $msg;
                    $mail->save();

                    SendEmail::dispatch($mail);

                    session(['success' => 'Staff added to learning path']);
                } else {
                    session(['error' => 'Unable to add staff to learning path!']);
                }
            }

            // $group_staff = new Learning_path_staff();
            // $group_staff->company_id = $company->id;
            // $group_staff->learning_path_id = $learning_path_id;
            // $group_staff->user_id = $user_id;
            // $group_staff->save();

            // $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
            // if ($company->url != "") {
            //     $loginUrl = $company->url . '/login';
            // }


            // if ($group_staff) {
            //     //re-assign all courses assigned group to user

            //     //send email
            //     $mail = new Mail;
            //     $mail->subject = 'Learning Path Assignment';
            //     $mail->to = $staff->email;
            //     $mail->company_id = $company->id;
            //     $mail->user_id = $staff->id;
            //     $mail->email_notification_id = $email_notification_id;
            //     $user_name =  $staff->firstname . ' ' . $staff->lastname;

            //     $msg = Emailcontent::getContent('add-path');
            //     $msg = str_replace('{{path}}', $learning_path->name, $msg);
            //     $msg = str_replace('{{name}}', $user_name, $msg);
            //     $msg = str_replace('{{login}}', $loginUrl, $msg);
            //     $mail->content = $msg;
            //     $mail->save();

            //     SendEmail::dispatch($mail);

            //     session(['success' => 'Staff added to learning path']);
            // } else {
            //     session(['error' => 'Unable to add staff to learning path!']);
            // }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function MultipleassignStaffToLearningPath(Request $request, $learning_path_id)
    {
        try {
            $company = $request->tenant;

            $request->validate([
                'excel' => 'required|file|mimes:xlsx,xls,csv|max:2048',
            ]);

            if ($request->hasFile('excel')) {
                if ($request->file('excel')->isValid()) {

                    if ($request->getHost() == "lms.fcmb.com") {
                        $url = 'https://lms.fcmb.com';
                    } else {
                        $url = 'https://' . $company->domain . '.' . config('app.domain');
                    }

                    $uploadStaff = new UploadStaff();
                    $path = $request->file('excel')->store('');

                    $uploadStaff->path = public_path('images/' . $path);
                    $uploadStaff->company_id = $company->id;
                    $uploadStaff->url = $url;
                    $uploadStaff->save();
                    //
                    //                    \App\Jobs\UploadStaff::dispatch($uploadStaff);



                    // dd($request->file('excel'));

                    $gender_male = Gender::where('name', 'Male')->first();
                    $gender_female = Gender::where('name', 'Female')->first();

                    $staff_role_id = Role::getId('staff');
                    $active_status_id = Status::getId('active');
                    $today = date('Y-m-d');
                    $mail_template = Emailcontent::getContent('welcome-staff');

                    $rows = Excel::toArray(new ExcelImport(), $request->file('excel'));
                    if (is_array($rows[0])) {
                        $i = 0;
                        $m = 0;
                        foreach ($rows[0] as $item) {
                            # code...
                            if ($i > 0) {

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
                                        $password = uniqid();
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
                                        $user->password = Hash::make($password);
                                        $user->save();


                                        //send email
                                        $mail = new Mail;
                                        $mail->subject = 'Welcome to ' . getConfig('app.name');
                                        $mail->to = $email;
                                        $mail->company_id = $company->id;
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

                                        SendEmail::dispatch($mail);

                                        $m++;
                                    }

                                    //add the new user to a learning path
                                    $learning_path = Learning_path::find($learning_path_id);
                                    $is_exist = Learning_path_staff::where('user_id', $user->id)
                                        ->where('learning_path_id', $learning_path_id)
                                        ->first();

                                    $learning_path_course = Learning_path_course::where('learning_path_id', $learning_path_id)->get();

                                    if (!is_object($is_exist)) {
                                        $email_notification = Email_notification::getId('learning-path');
                                        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

                                        $group_staff = new Learning_path_staff();
                                        $group_staff->company_id = $company->id;
                                        $group_staff->learning_path_id = $learning_path_id;
                                        $group_staff->user_id = $user->id;
                                        $group_staff->save();

                                        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                                        if ($company->url != "") {
                                            $loginUrl = $company->url . '/login';
                                        }

                                        if ($group_staff) {

                                            foreach ($learning_path_course as $key => $l_path_c) {
                                                do {
                                                    $reference = "cus" . $l_path_c->course_id . time();
                                                    $is_exist = Course_user::where('reference', $reference)->first();
                                                } while (!is_null($is_exist));

                                                //check if duration has been set for course
                                                $course_duration = Course_duration::where('company_id', $company->id)
                                                    ->where('course_id', $l_path_c->course_id)
                                                    ->orderBy('id', 'desc')
                                                    ->first();

                                                //assign user to course user table
                                                $course_user = new Course_user();
                                                $course_user->user_id = $user->id;
                                                $course_user->course_id = $l_path_c->course_id;
                                                $course_user->learning_path_id = $l_path_c->learning_path_id;
                                                $course_user->learning_path_level_id = $l_path_c->learning_path_level_id;
                                                $course_user->reference = $reference;
                                                $course_user->assigned_date = date('Y-m-d H:i:s');
                                                $course_user->status_id = Status::getId('not-started');
                                                $course_user->company_id = $company->id;
                                                $course_user->course_duration_id = $course_duration->id ?? 1;
                                                $course_user->course_mode_id = CourseMode::getId('assigned');
                                                $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
                                                $course_user->department_id = $user->department_id;
                                                // dd($course_user);
                                                $course_user->save();
                                            }



                                            //re-assign all courses assigned group to user

                                            //send email
                                            $mail = new Mail;
                                            $mail->subject = 'Learning Path Assignment';
                                            $mail->to = $user->email;
                                            $mail->company_id = $company->id;
                                            $mail->user_id = $user->id;
                                            $mail->email_notification_id = $email_notification_id;
                                            $user_name =  $user->firstname . ' ' . $user->lastname;

                                            $msg = Emailcontent::getContent('add-path');
                                            $msg = str_replace('{{path}}', $learning_path->name, $msg);
                                            $msg = str_replace('{{name}}', $user_name, $msg);
                                            $msg = str_replace('{{login}}', $loginUrl, $msg);
                                            $mail->content = $msg;
                                            $mail->save();

                                            SendEmail::dispatch($mail);

                                            session(['success' => 'Staff added to learning path']);
                                        } else {
                                            session(['error' => 'Unable to add staff to learning path!']);
                                        }
                                    }
                                }
                            }
                            $i++;
                        }
                    }
                }
            }

            // return redirect('hr/staff')->with('success', 'Excel uploaded for processing!');
            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignAndReassignMult(string $action, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'string',
            'start' => 'required_if:action,reassign|date|nullable',
            'end' => 'required_if:action,reassign|date|nullable',
            'courseId' => 'required|string',
        ]);

        if ($validator->fails()) {
            $msg = $validator->messages()->first();
            return $request->ajax()
                ? response()->json(['message' => $msg], 422)
                : redirect("hr/course/staff/{$request->courseId}")->with("error", $msg);
        }

        $validated = $validator->validated();

        try {
            $company = $request->tenant; // Consider explicitly typing this
            $courseUserIds = $validated['ids'];
            $data = [
                'start' => $validated['start'] ?? null,
                'end' => $validated['end'] ?? null,
                'userIds' => $courseUserIds,
                "courseId" => $validated['courseId']
            ];

            $courseUsers = Course_user::whereIn('id', $courseUserIds)->get();

            if ($courseUsers->isEmpty()) {
                return response()->json(['message' => "No course users found"], 404);
            }

            $hrName = Auth::user()?->fullname ?? 'HR';

            $batch = Bus::batch([
                new InitReassignOrUnAssignCourseMaxUser($company, $data, $action, $hrName)
            ])->allowFailures()->dispatch();

            $message = "Operation is running in background";

            return $request->ajax()
                ? response()->json(["message" => $message, 'data' => ["batchId" => $batch->id]], 202)
                : redirect("hr/course/staff/{$request->courseId}")->with("success", $message);
        } catch (\Throwable $e) {
            report($e);
            throw new PageException($e->getMessage(), 500);
        }
    }
}
