<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Jobs\GenerateCertificate;
use App\Jobs\SendAttachment;
use App\Jobs\SendEmail;
use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Company;
use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_company;
use App\Models\Course_duration;
use App\Models\Course_rating;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Course_user_scormlog;
use App\Models\Course_view;
use App\Models\CourseMode;
use App\Models\CourseProgressTracker;
use App\Models\Department;
use App\Models\Device;
use App\Models\Emailcontent;
use App\Models\Learning_path;
use App\Models\Learning_path_course;
use App\Models\Learning_path_course_user;
use App\Models\Learning_path_duration;
use App\Models\Learning_path_level;
use App\Models\Learning_path_staff;
use App\Models\Mail;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\Quiz_result;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Scorm_log;
use App\Models\Status;
use App\Models\SurveyResponse;
use App\Models\Training;
use App\Models\TrainingCalenderStaff;
use App\User;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Jenssegers\Agent\Agent;
use PhpParser\Node\Expr\AssignOp\Mod;

use Illuminate\Support\Facades\Storage;

//use Validator;

class SfCourseController extends Controller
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
        $this->data['pagename'] = 'course';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {

            $user_id = Auth::id();

            $uncompletedID = Status::getId('uncompleted');
            $completedID = Status::getId('completed');
            $inProgressID = Status::getId('in-progress');
            $requestedID = CourseMode::getId('requested');

            $this->data['company'] = $company = $request->tenant;
            $this->data['inprogress_status_id'] = Status::getId('in-progress');

            $this->data['requested_course'] = Course_request::where('user_id', $user_id)
                ->whereNull('status_id')
                ->with('course')
                ->get();

            $this->data['assigned_paths'] = Learning_path_staff::where('user_id', $user_id)
                ->with('learningPath', 'learningDuration')
                ->get();
            // dd($this->data['assigned_paths']);


            $self_enrolled_id = Course_assignment_type::getId('self-enrollment');

            // $usercourses = Course_user::where('user_id', $user_id)->get();

            // dd($usercourses);

            $this->data['assigned_course'] = Course_user::where('user_id', $user_id)->where('learning_path_id', null)
                ->with(['course', 'duration'])
                ->where(function ($query) {
                    $query->where('course_mode_id', NULL)
                        ->orWhere('course_mode_id', '!=', CourseMode::getId('requested'));
                })
                ->where('status_id', '!=', $uncompletedID)
                ->where('status_id', '!=', $completedID)
                ->where('status_id', '!=', $inProgressID)
                ->orderBy('id', 'desc')
                ->whereNull('visible')
                ->get();

            // dd($this->data['assigned_paths']);

            $this->data['user_requested_courses'] = Course_user::where('user_id', $user_id)->where('learning_path_id', null)
                ->with(['course', 'duration'])
                ->where('course_mode_id', $requestedID)
                ->where('status_id', '!=', $uncompletedID)
                ->where('status_id', '!=', $completedID)
                ->orderBy('id', 'desc')
                ->whereNull('visible')
                ->get();


            //            dd($this->data['user_requested_courses']);


            $this->data['self_enrolled_courses'] = Course_user::where('user_id', $user_id)->where('learning_path_id', null)
                ->with(['course', 'course.courseDuration'])
                ->whereNull('visible')
                ->whereNull('status_id')
                ->where('course_assignment_type_id', $self_enrolled_id)
                ->get();


            $this->data['completed_courses'] = Course_user::where('user_id', $user_id)
                ->with('course')
                ->orderBy('id', 'desc')
                ->where('status_id', Status::getId('completed', 'course'))
                ->paginate($this->page_count);


            $this->data['uncompleted_courses'] = Course_user::where('user_id', $user_id)
                ->with('course')
                ->whereIn('status_id', [
                    Status::getId('uncompleted', 'course'),
                    Status::getId('failed', 'course'),
                ])
                ->paginate($this->page_count);

            // $this->data['uncompleted_courses'] = Course_user::where('user_id', $user_id)
            //     ->with('course')
            //     ->where('status_id', Status::getId('uncompleted', 'course'))
            //     ->paginate($this->page_count);



            $this->data['staff_course_page'] = 'yes';
            $this->data['timeSpent'] = 'yes';

            // Get the survey responses and map course IDs manually
            $this->data['takensurvey'] = SurveyResponse::where('user_id', $user_id)
                ->with('course_user.course')
                ->get()
                ->map(function ($surveyResponse) {
                    // Check if 'course_user' exists and has a 'course' relationship
                    if (isset($surveyResponse->course_user[0]->course->id)) {
                        return $surveyResponse->course_user[0]->course->id;
                    }
                    return null;
                })
                ->filter() // Remove null values
                ->toArray();


            // @if(!$takensurvey)
            // @endif
            // dd($this->data['assigned_course']);

            return view('staff.course.staff_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function inprogress(Request $request)
    {
        $this->data['pagename'] = 'inprogress';
        try {

            $user_id = Auth::id();

            $this->data['company'] = $request->tenant;
            $inprogress_status_id = Status::getId('in-progress');


            $this->data['courses'] = Course_user::where('user_id', $user_id)
                ->where('status_id', $inprogress_status_id)
                ->has('course')
                //                ->has('course.courseDuration')
                //                ->has('duration')
                ->with(['course', 'course.courseDuration', 'duration'])
                ->orderBy('id', 'desc')
                ->whereNull('visible')
                ->get();



            $this->data['staff_course_page'] = 'yes';
            $this->data['timeSpent'] = 'yes';

            // dd($this->data['courses']);

            return view('staff.course.course_inprogress')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathCourses(Request $request, $slug)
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

            // $this->data['levels'] = Learning_path_level::where('learning_path_id', $learning_path->id)
            //     ->orderBy('name', 'asc')
            //     ->get();

            // $plucklevels = Learning_path_level::where('learning_path_id', $learning_path->id)
            //     ->orderBy('name', 'asc') 
            //     ->pluck('id');

            $this->data['levels'] = Learning_path_level::where('learning_path_id', $learning_path->id)
                ->orderByRaw('CAST(name AS UNSIGNED) ASC')
                ->get();

            $plucklevels = Learning_path_level::where('learning_path_id', $learning_path->id)
                ->orderByRaw('CAST(name AS UNSIGNED) ASC')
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

            return view('staff.course.learningpath_courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function takeCourse(Request $request, $course_user_id, $slug)
    {
        try {
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;
            $baseDomain = 'https://' . $company->domain . '.davtonlms.com/';
            if ($company->url != "") {
                $baseDomain = $company->url . '/';
            }

            $this->data['course_user'] = $course_user = Course_user::find($course_user_id);
            $this->data['course'] = $course = $course_user->course;


            // dd( $course_user->duration);
            //get course duration
            $courseDuration = $course_user->duration;
            // $courseDuration = Course_duration::where('course_id', $course->id)->where('company_id', $company->id)->latest()->first();

            if ($this->data['course_user']->learning_path_id) {
                $lpDuration = Learning_path_duration::where('learning_path_id', $this->data['course_user']->learning_path_id)->where('company_id', $company->id)->latest()->first();

                if (is_object($lpDuration)) {
                    $courseStartDate = date("Y-m-d", strtotime($lpDuration->start));
                    $courseEndDate = date("Y-m-d", strtotime($lpDuration->end));
                    $today = date("Y-m-d");

                    if ($courseStartDate > $today) {
                        return redirect("sf/course")->with('error', 'Learning Path not active yet!');
                    }

                    if ($courseEndDate < $today) {
                        return redirect("sf/course")->with('error', 'Learning path duration has expired!');
                    }
                }
            } else {
                if (is_object($courseDuration)) {
                    $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));
                    $courseEndDate = date("Y-m-d", strtotime($courseDuration->end));
                    $today = date("Y-m-d");

                    // dd($courseStartDate, $courseEndDate, $today, $course->id);
                    if ($courseStartDate > $today) {
                        return redirect("sf/course")->with('error', 'Course not active yet!');
                    }

                    if ($courseEndDate < $today) {
                        return redirect("sf/course")->with('error', 'Course duration has expired!');
                    }
                }
            }



            if (!is_object($course)) {
                return back()->with('error', 'Course does not exist!');
            }

            $user = Auth::user();

            //log user device
            $agent = new Agent();
            $device_type = $agent->isMobile() ? 1 : 2;
            $device = new Device();
            $device->company_id = $company->id;
            $device->department_id = $user->department_id;
            $device->course_id = $course->id;
            $device->user_id = $user->id;
            $device->os = $agent->platform();
            $device->name = $agent->device();
            $device->browser = $agent->browser();
            $device->type = $device_type;
            $device->purpose = 'view_course';
            $device->save();



            //determine course type
            if (!is_object($course->type)) {
                return back()->with('error', 'Invalid Course type');
            }

            if ($course->type->slug == "scorm") {

                return redirect("sf/course/playscorm/" . $course_user_id . "/" . $course->slug);
            }

            $this->data['course_id'] = $course->id;

            //get number of views
            $view_count = Course_view::where('course_user_id', $course_user_id)->count();

            $course_user = Course_user::where('id', $course_user_id)->first();

            if (is_object($course_user)) {
                $this->data['course_user_id'] = $course_user->id;
            } else {
                $this->data['course_user_id'] = 0;
            }

            if ($view_count == 0) {
                //update course user
                //this is the first time of taking course
                //set progress bar to 25
                if (is_object($course_user)) {
                    $course_user->progress_bar = 25;
                    $course_user->status_id = Status::getId('in-progress');
                    $course_user->start_date = date('Y-m-d');
                    $course_user->save();
                }
            } else {
                // Subsequent views: add 5% but cap at 60%
                $newProgress = $course_user->progress_bar + 5;
                if ($newProgress > 60) {
                    $newProgress = 60;
                }
                $course_user->progress_bar = $newProgress;
                $course_user->status_id = Status::getId('in-progress');
                $course_user->save();
            }


            //check if course has any quiz
            //            $hasQuiz = Quiz::where('course_id',$course->id)->count();

            //            if($hasQuiz == 0 ){
            //                $this->data['showCompleteBtn'] = true;
            //            } else {
            //                $this->data['showCompleteBtn'] = false;
            //            }

            $this->data['showCompleteBtn'] = true;


            //log course view
            $course_view = new Course_view();
            $course_view->user_id = Auth::id();
            $course_view->course_id = $course->id;
            $course_view->course_user_id = $course_user_id;
            $course_view->save();


            $this->data['modules'] = $course->modules;

            $this->data['course_page'] = 'yes';
            $this->data['preview_page'] = 'yes';

            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            //get first course module
            $module = $course->modules()->orderBy('position', 'asc')->first();

            if (is_object($module)) {

                if (is_object($module->topics) && count($module->topics) > 0) {
                    //get first module's topic
                    $topic = $module->topics()->first();

                    if (is_object($topic) && count($module->topics) > 0) {
                        //get topic's primary content
                        $primary_content = $topic->pryResource;

                        if (is_object($primary_content)) {

                            // Attempt to fetch primary content from course_progress_tracker table else use Mr koredes code
                            $this->data['primary_content'] = $this->maybe_has_last_content($primary_content);



                            if (is_object($primary_content->category)) {
                                if ($primary_content->category->slug == 'text') {
                                    $this->data['primary_content'] = $baseDomain . $primary_content->content;
                                }
                            }

                            //                          $this->data['primary_content'] = asset($primary_content->content);
                        } else {
                            $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                        }
                        $this->data['can_download'] =  $primary_content->enable_download;
                    } else {
                        session(['error' => 'Course module has no topics attached!']);
                        return back();
                    }
                } else {
                    $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                }
            } else {
                session(['error' => 'Course has no modules yet']);
                return back();
            }



            return view('staff.course.take_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function Sprout(Request $request)
    {
        try {

            return view('staff.course.sprout')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function takeScormCourse(Request $request, $course_user_id, $slug)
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

            if (!is_object($course_user)) {

                return redirect("sf/course")->with('error', 'Invalid course selected!');
            }

            $this->data['course'] = $course = $course_user->course;

            //get course duration
            // $courseDuration = Course_duration::where('course_id', $course->id)->where('company_id', $company->id)->latest()->first();
            $courseDuration = $course_user->duration;

            if ($course_user->learning_path_id) {
                // $lpDuration = Learning_path_duration::where('learning_path_id', $course_user->learning_path_id)->where('company_id', $company->id)->latest()->first();
                $lpDuration = $course_user->learningPathDuration;

                if (is_object($lpDuration)) {
                    $courseStartDate = date("Y-m-d", strtotime($lpDuration->start));
                    $courseEndDate = date("Y-m-d", strtotime($lpDuration->end));
                    $today = date("Y-m-d");

                    if ($courseStartDate > $today) {
                        return redirect("sf/course")->with('error', 'Learning Path not active yet!');
                    }

                    if ($courseEndDate < $today) {
                        return redirect("sf/course")->with('error', 'Learning path duration has expired!');
                    }
                }
            } else {
                if (is_object($courseDuration)) {
                    $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));
                    $courseEndDate = date("Y-m-d", strtotime($courseDuration->end));
                    $today = date("Y-m-d");

                    if ($courseStartDate > $today) {
                        return redirect("sf/course")->with('error', 'Course not active yet!');
                    }

                    if ($courseEndDate < $today) {
                        return redirect("sf/course")->with('error', 'Course duration has expired!');
                    }
                }
            }



            //get retake count
            if (!is_object($course)) {
                return redirect("sf/course")->with('error', 'Course does not exist!');
            }

            //determine course type
            if (!is_object($course->type)) {
                return redirect("sf/course")->with('error', 'Invalid Course type');
            }



            if ($course->type->slug != "scorm") {
                return redirect("sf/course/play/" . $course_user->id . '/' . $course->slug);
            }


            if (!is_object($course->scorm_type)) {
                return redirect("sf/course")->with('error', 'unknown scorm type');
            }


            //            $course_user = Course_user::where('course_id',$course->id)
            //                ->where('user_id',Auth::id())
            //                ->orderBy('id','desc')
            //                ->first();

            if (!is_object($course_user)) {
                return redirect("sf/course")->with('error', 'Course not yet assigned to you');
            }



            //get number of views
            $view_count = Course_view::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->where('course_user_id', $course_user->id)
                ->count();

            if ($view_count == 0) {
                //update course user
                //this is the first time of taking course
                //set progress bar to 25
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
                    return redirect('sf/course/playscorm/' . $course->slug)->with('error', 'Module not found');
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
            $course_view = new Course_view();
            $course_view->user_id = Auth::id();
            $course_view->course_id = $course->id;
            $course_view->course_user_id = $course_user->id;
            $course_view->save();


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
    
    public function takeLearingPathCourse(Request $request, $course_id, $lpcid)
    {
        try {

            
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;
            $courseStatusID = Status::getId('completed');

            $user_id = Auth::id();
            $baseDomain = 'https://' . $company->domain . '.davtonlms.com/';
            if ($company->url != "") {
                $baseDomain = $company->url . "/";
            }


            $this->data['session'] = 'uc_' . Auth::id() . time();
            $this->data['scormlog_url'] = url('api/savescormlms');

            $learning_path_course = Learning_path_course::find($lpcid);
            if (!is_object($learning_path_course)) {

                return redirect("sf/course")->with('error', 'Invalid learning path ID!');
            }



            $course_user = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
                ->where('user_id', $user_id)
                ->where('course_id', $learning_path_course->course_id)
                ->first();


            if (!is_object($course_user)) {

                return redirect("sf/course")->with('error', 'Invalid course selected!');
            }

            //get all the courses and learning part that a user has access
            $getallUserLearniingpathcourse = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
                ->where('user_id', $user_id)
                ->get();
            $course_lp_status_array = [];

            //loop through the result and see where the result stand
            foreach ($getallUserLearniingpathcourse as $lp) {
                $learning_path_level_id = $lp->learning_path_level_id;
                $status_id = $lp->status_id;
                // Check if the learning_path_level_id already exists in the array
                if (isset($course_lp_status_array[$learning_path_level_id])) {
                    // If it exists, check if the current status_id is not 10
                    if ($status_id != 10) {
                        // Update the array with the current status_id if it's not 10
                        $course_lp_status_array[$learning_path_level_id] = $status_id;
                    }
                } else {
                    // If it doesn't exist, simply add the status_id to the array
                    $course_lp_status_array[$learning_path_level_id] = $status_id;
                }
            }


            // Get the array of course_ids (keys)
            $lp_level_course_ids = array_keys($course_lp_status_array);

            // Find the index of the current course in the array
            $current_lpcourse_index = array_search($learning_path_course->learning_path_level_id, $lp_level_course_ids);

            // Check if the current course is not the first in the array
            if ($current_lpcourse_index > 0) {
                // Loop through all courses before the current course
                for ($i = 0; $i < $current_lpcourse_index; $i++) {
                    $previous_lp_course_id = $lp_level_course_ids[$i]; // Get the previous course id

                    // Check if the previous course has the complete status_id
                    if ($course_lp_status_array[$previous_lp_course_id] != $courseStatusID) {
                        // If any previous course is not completed, return a message
                        return back()->with('error', 'Please complete the preceding learning path, before you continue with this course.');
                    }
                }

                // If all previous courses are completed, allow access to the current course
                echo "";
            }

            //getting the courses in a particular level that the course exist
            $user_course_level = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
                ->where('user_id', $user_id)
                ->where('learning_path_level_id', $course_user->learning_path_level_id)
                ->get();

            $course_status_array = [];

            // Loop through the result and build the associative array
            foreach ($user_course_level as $course) {
                $course_status_array[$course->course_id] = $course->status_id; // Assuming 'status_id' holds the status
            }

            // Get the array of course_ids (keys)
            $course_ids = array_keys($course_status_array);

            // Find the index of the current course in the array
            $current_course_index = array_search($course_id, $course_ids);

            // Check if the current course is not the first in the array
            if ($current_course_index > 0) {
                // Loop through all courses before the current course
                for ($i = 0; $i < $current_course_index; $i++) {
                    $previous_course_id = $course_ids[$i]; // Get the previous course id

                    // Check if the previous course has the complete status_id
                    if ($course_status_array[$previous_course_id] != $courseStatusID) {
                        // If any previous course is not completed, return a message
                        return back()->with('error', 'Please complete the preceding course, before you continue with this course.');
                    }
                }

                // If all previous courses are completed, allow access to the current course
                echo "continue";
            }


            //fetch all completed courses under the same course level and learning path and check if this present course is completed.
            $previous_completed_courses = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
                ->where('user_id', $user_id)
                ->where('learning_path_level_id', $course_user->learning_path_level_id) // Same level
                ->where('status_id', $courseStatusID) // Ensure they are completed
                ->pluck('course_id');

            if ($previous_completed_courses->contains($course_id)) {
                return back()->with('error', 'Course completed proceed to the next course');
            }

            //checking if the previous learning path is completed before proceeding
            // dd($previous_completed_courses);

            $this->data['course'] = $course = $course_user->course;

            //get course duration
            $lpDuration = Learning_path_duration::where('learning_path_id', $learning_path_course->learning_path_id)->where('company_id', $company->id)->latest()->first();

            

            if (is_object($lpDuration)) {
                $courseStartDate = date("Y-m-d", strtotime($lpDuration->start));
                $courseEndDate = date("Y-m-d", strtotime($lpDuration->end));
                $today = date("Y-m-d");

                if ($courseStartDate > $today) {
                    return redirect("sf/course")->with('error', 'Learning Path not active yet!');
                }

                if ($courseEndDate < $today) {
                    return redirect("sf/course")->with('error', 'Learning path duration has expired!');
                }
            } else {
                // $courseDuration = Course_duration::where('course_id', $course->id)->where('company_id', $company->id)->latest()->first();
                $courseDuration = $course_user->duration;


                if (is_object($courseDuration)) {
                    $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));
                    $courseEndDate = date("Y-m-d", strtotime($courseDuration->end));
                    $today = date("Y-m-d");

                    if ($courseStartDate > $today) {
                        return redirect("sf/course")->with('error', 'Course not active yet!');
                    }

                    if ($courseEndDate < $today) {
                        return redirect("sf/course")->with('error', 'Course duration has expired!');
                    }
                }
            }


            //get retake count
            if (!is_object($course)) {
                return redirect("sf/course")->with('error', 'Course does not exist!');
            }

            //determine course type
            if (!is_object($course->type)) {
                return redirect("sf/course")->with('error', 'Invalid Course type');
            }



            if ($course->type->slug != "scorm") {
                return redirect("sf/course/play/" . $course_user->id . '/' . $course->slug);
            }


            if (!is_object($course->scorm_type)) {
                return redirect("sf/course")->with('error', 'unknown scorm type');
            }


            //            $course_user = Course_user::where('course_id',$course->id)
            //                ->where('user_id',Auth::id())
            //                ->orderBy('id','desc')
            //                ->first();

            if (!is_object($course_user)) {
                return redirect("sf/course")->with('error', 'Course not yet assigned to you');
            }



            //get number of views
            $view_count = Course_view::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->where('course_user_id', $course_user->id)
                ->count();

            // dd($view_count, $course_user->id, $course->id);


            if ($view_count == 0) {
                //update course user
                //this is the first time of taking course
                //set progress bar to 25
                $course_user->progress_bar = 25;
                $course_user->status_id = Status::getId('in-progress');
                $course_user->start_date = date('Y-m-d H:i:s');
                $course_user->save();
            } else {
                // Subsequent views: add 5% but cap at 60%
                $newProgress = $course_user->progress_bar + 5;
                if ($newProgress > 60) {
                    $newProgress = 60;
                }
                $course_user->progress_bar = $newProgress;
                $course_user->status_id = Status::getId('in-progress');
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
                    return redirect('sf/course/playscorm/' . $course->slug)->with('error', 'Module not found');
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
            $course_view = new Course_view();
            $course_view->user_id = Auth::id();
            $course_view->course_id = $course->id;
            $course_view->course_user_id = $course_user->id;
            $course_view->save();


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

    // public function takeLearingPathCourse(Request $request, $course_id, $lpcid)
    // {
    //     try {


    //         $this->data['title'] = 'Course Preview';
    //         $this->data['company'] = $company = $request->tenant;
    //         $courseStatusID = Status::getId('completed');

    //         $user_id = Auth::id();
    //         $baseDomain = 'https://' . $company->domain . '.davtonlms.com/';
    //         if ($company->url != "") {
    //             $baseDomain = $company->url . "/";
    //         }


    //         $this->data['session'] = 'uc_' . Auth::id() . time();
    //         $this->data['scormlog_url'] = url('api/savescormlms');

    //         $learning_path_course = Learning_path_course::find($lpcid);
    //         if (!is_object($learning_path_course)) {

    //             return redirect("sf/course")->with('error', 'Invalid learning path ID!');
    //         }



    //         $course_user = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
    //             ->where('user_id', $user_id)
    //             ->where('course_id', $learning_path_course->course_id)
    //             ->first();



    //         if (!is_object($course_user)) {

    //             return redirect("sf/course")->with('error', 'Invalid course selected!');
    //         }

    //         //get all the courses and learning part that a user has access
    //         $getallUserLearniingpathcourse = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
    //             ->where('user_id', $user_id)
    //             ->get();
    //         $course_lp_status_array = [];

    //         //loop through the result and see where the result stand
    //         foreach ($getallUserLearniingpathcourse as $lp) {
    //             $learning_path_level_id = $lp->learning_path_level_id;
    //             $status_id = $lp->status_id;
    //             // Check if the learning_path_level_id already exists in the array
    //             if (isset($course_lp_status_array[$learning_path_level_id])) {
    //                 // If it exists, check if the current status_id is not 10
    //                 if ($status_id != 10) {
    //                     // Update the array with the current status_id if it's not 10
    //                     $course_lp_status_array[$learning_path_level_id] = $status_id;
    //                 }
    //             } else {
    //                 // If it doesn't exist, simply add the status_id to the array
    //                 $course_lp_status_array[$learning_path_level_id] = $status_id;
    //             }
    //         }

    //         // dd($course_lp_status_array);
    //         // Get the array of course_ids (keys)
    //         $lp_level_course_ids = array_keys($course_lp_status_array);

    //         // Find the index of the current course in the array
    //         $current_lpcourse_index = array_search($learning_path_course->learning_path_level_id, $lp_level_course_ids);

    //         // Check if the current course is not the first in the array
    //         if ($current_lpcourse_index > 0) {
    //             // Loop through all courses before the current course
    //             for ($i = 0; $i < $current_lpcourse_index; $i++) {
    //                 $previous_lp_course_id = $lp_level_course_ids[$i]; // Get the previous course id

    //                 // Check if the previous course has the complete status_id
    //                 if ($course_lp_status_array[$previous_lp_course_id] != $courseStatusID) {
    //                     // If any previous course is not completed, return a message
    //                     return back()->with('error', 'Please complete the preceding learning path, before you continue with this course.');
    //                 }
    //             }

    //             // If all previous courses are completed, allow access to the current course
    //             echo "continue";
    //         }

    //         //getting the courses in a particular level that the course exist
    //         $user_course_level = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
    //             ->where('user_id', $user_id)
    //             ->where('learning_path_level_id', $course_user->learning_path_level_id)
    //             ->get();

    //         $course_status_array = [];

    //         // Loop through the result and build the associative array
    //         foreach ($user_course_level as $course) {
    //             $course_status_array[$course->course_id] = $course->status_id; // Assuming 'status_id' holds the status
    //         }

    //         // Get the array of course_ids (keys)
    //         $course_ids = array_keys($course_status_array);

    //         // Find the index of the current course in the array
    //         $current_course_index = array_search($course_id, $course_ids);

    //         // Check if the current course is not the first in the array
    //         if ($current_course_index > 0) {
    //             // Loop through all courses before the current course
    //             for ($i = 0; $i < $current_course_index; $i++) {
    //                 $previous_course_id = $course_ids[$i]; // Get the previous course id

    //                 // Check if the previous course has the complete status_id
    //                 if ($course_status_array[$previous_course_id] != $courseStatusID) {
    //                     // If any previous course is not completed, return a message
    //                     return back()->with('error', 'Please complete the preceding course, before you continue with this course.');
    //                 }
    //             }

    //             // If all previous courses are completed, allow access to the current course
    //             echo "continue";
    //         }


    //         //fetch all completed courses under the same course level and learning path and check if this present course is completed.
    //         $previous_completed_courses = Course_user::where('learning_path_id', $learning_path_course->learning_path_id)
    //             ->where('user_id', $user_id)
    //             ->where('learning_path_level_id', $course_user->learning_path_level_id) // Same level
    //             ->where('status_id', $courseStatusID) // Ensure they are completed
    //             ->pluck('course_id');

    //         if ($previous_completed_courses->contains($course_id)) {
    //             return back()->with('error', 'Course completed proceed to the next course');
    //         }

    //         //checking if the previous learning path is completed before proceeding
    //         // dd($previous_completed_courses);

    //         $this->data['course'] = $course = $course_user->course;

    //         //get course duration
    //         $lpDuration = Learning_path_duration::where('learning_path_id', $learning_path_course->learning_path_id)->where('company_id', $company->id)->latest()->first();


    //         if (is_object($lpDuration)) {
    //             $courseStartDate = date("Y-m-d", strtotime($lpDuration->start));
    //             $courseEndDate = date("Y-m-d", strtotime($lpDuration->end));
    //             $today = date("Y-m-d");

    //             if ($courseStartDate > $today) {
    //                 return redirect("sf/course")->with('error', 'Learning Path not active yet!');
    //             }

    //             if ($courseEndDate < $today) {
    //                 return redirect("sf/course")->with('error', 'Learning path duration has expired!');
    //             }
    //         }else{
    //             $courseDuration = Course_duration::where('course_id', $course->id)->where('company_id', $company->id)->latest()->first();


    //             if (is_object($courseDuration)) {
    //                 $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));
    //                 $courseEndDate = date("Y-m-d", strtotime($courseDuration->end));
    //                 $today = date("Y-m-d");

    //                 if ($courseStartDate > $today) {
    //                     return redirect("sf/course")->with('error', 'Course not active yet!');
    //                 }

    //                 if ($courseEndDate < $today) {
    //                     return redirect("sf/course")->with('error', 'Course duration has expired!');
    //                 }
    //             }
    //         }




    //         //get retake count
    //         if (!is_object($course)) {
    //             return redirect("sf/course")->with('error', 'Course does not exist!');
    //         }

    //         //determine course type
    //         if (!is_object($course->type)) {
    //             return redirect("sf/course")->with('error', 'Invalid Course type');
    //         }



    //         if ($course->type->slug != "scorm") {
    //             return redirect("sf/course/play/" . $course_user->id . '/' . $course->slug);
    //         }


    //         if (!is_object($course->scorm_type)) {
    //             return redirect("sf/course")->with('error', 'unknown scorm type');
    //         }


    //         //            $course_user = Course_user::where('course_id',$course->id)
    //         //                ->where('user_id',Auth::id())
    //         //                ->orderBy('id','desc')
    //         //                ->first();

    //         if (!is_object($course_user)) {
    //             return redirect("sf/course")->with('error', 'Course not yet assigned to you');
    //         }



    //         //get number of views
    //         $view_count = Course_view::where('user_id', Auth::id())
    //             ->where('course_id', $course->id)
    //             ->where('course_user_id', $course_user->id)
    //             ->count();

    //         if ($view_count == 0) {
    //             //update course user
    //             //this is the first time of taking course
    //             //set progress bar to 25
    //             $course_user->progress_bar = 25;
    //             $course_user->status_id = Status::getId('in-progress');
    //             $course_user->start_date = date('Y-m-d H:i:s');
    //             $course_user->save();
    //         }


    //         //get course modules
    //         $this->data['module_page'] = false;
    //         if ($course->scorm_type->slug == "module") {
    //             $this->data['module_page'] = true;
    //         }

    //         $this->data['modules'] = Module::where('course_id', $course->id)->get();

    //         $this->data['course_id'] = $course->id;
    //         $this->data['module_id'] = null;



    //         if (isset($_GET['m'])) {
    //             $module = Module::where('slug', $_GET['m'])->where('course_id', $course->id)->first();

    //             if (!is_object($module)) {
    //                 return redirect('sf/course/playscorm/' . $course->slug)->with('error', 'Module not found');
    //             }

    //             $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $module->slug . '/index_lms.html';
    //             $this->data['course_name'] = $module->name;
    //             $this->data['module_id'] =  $module->id;
    //             $this->data['created_at'] = $module->created_at;
    //         } else {

    //             $this->data['scorm_link'] = $baseDomain . 'scorm_zip/' . $course->slug . '/index_lms.html';
    //             $this->data['course_name'] = $course->name;
    //             $this->data['created_at'] = $course->created_at;
    //         }


    //         //log course view
    //         $course_view = new Course_view();
    //         $course_view->user_id = Auth::id();
    //         $course_view->course_id = $course->id;
    //         $course_view->course_user_id = $course_user->id;
    //         $course_view->save();


    //         $this->data['preview_page'] = 'yes';
    //         $this->data['scorm_page'] = 'yes';
    //         $this->data['course_user_id'] = $course_user->id;

    //         $user_scormlog = Course_user_scormlog::where('course_user_id', $course_user->id)->orderBy('id', 'DESC')->first();

    //         if (is_object($user_scormlog)) {
    //             $this->data['previous_state'] = json_decode($user_scormlog->log, true);
    //         }


    //         //get view count
    //         $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

    //         return view('staff.course.take_scorm_course')->with($this->data);
    //     } catch (\Exception $e) {
    //         throw new PageException($e);
    //     }
    // }

    public function takeSurvey(Request $request, $course_user_id, $slug)
    {
        try {


            $this->data['title'] = 'Course Survey';
            $this->data['company'] = $company = $request->tenant;

            $user_id = Auth::id();
            $baseDomain = 'https://' . $company->domain . '.davtonlms.com/';
            if ($company->url != "") {
                $baseDomain = $company->url . "/";
            }


            $course_user = Course_user::where('id', $course_user_id)
                ->where('user_id', $user_id)
                ->first();

            if (!is_object($course_user)) {

                return redirect("sf/course")->with('error', 'Invalid course selected!');
            }

            $this->data['course'] = $course = $course_user->course;
            $this->data['course_user_id'] = $course_user_id;

            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            return view('staff.course.take_survey')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function SubmitSurvey(Request $request)
    {
        $answer = $request->answer;
        $course_user = $request->course_user;
        $user_id = Auth::User()->id;

        $data = [
            'company_id' => Auth::User()->company_id,
            'course_user_id' =>  $course_user,
            'user_id' =>  $user_id,
            'question_1' =>  $answer["question1"],
            'question_2' =>  $answer["question2"],
            'question_3' =>  $answer["question3"],
            'question_4' =>  $answer["question4"],
            'question_5' =>  $answer["question5"],
            'question_6' =>  $answer["question6"],
            'question_7' =>  $answer["question7"],
            'question_8' =>  $answer["question8"],
        ];
        $save =  SurveyResponse::create($data);
        if ($save) {
            return "success";
        } else {
            return "failed";
        }
    }


    public function completeCourse(Request $request, $slug)
    {
        try {

            $validator = Validator::make(['slug' => $slug], [
                'slug' => 'required|exists:course,slug',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $company = $request->tenant;
            $course = Course::where('slug', $slug)->has('course_type')->first();
            $complete_id = Status::getId('completed');

            //check if course has already been saved
            $complete_status = Course_user::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('status_id', $complete_id)
                ->orderBy('id', 'desc')
                ->has('status')
                ->first();


            if (is_object($complete_status)) {
                return redirect('sf/course')->with('success', 'course submitted earlier!');
            }

            if (!is_object($course->course_type)) {
                return redirect('sf/course')->with('success', 'course submitted has unknown course type!');
            }


            $course_user = Course_user::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->orderBy('id', 'desc')
                ->first();

            $course_type = $course->course_type->slug;

            //check if its a scorm course
            if ($course->course_type->slug == 'scorm') {
                $updatedCourseUser = $this->markScormCourse($company, $slug, $course_user);
            } else {
                //check if course is mapped to a learning path
                $learning_path_course = Learning_path_course::where('learning_path_id', $course_user->learning_path_id)
                    ->where('learning_path_level_id', $course_user->learning_path_level_id)
                    ->where('course_id', $course->id)
                    ->first();

                if (is_object($learning_path_course)) {

                    //check if user is mapped to this learning path
                    $learning_path_staff = Learning_path_staff::where('user_id', Auth::id())
                        ->where('learning_path_id', $learning_path_course->learning_path_id)
                        ->first();

                    if (!is_object($learning_path_staff)) {
                        return redirect('sf/course')->with('success', 'course submitted, no learning path staff found!');
                    }


                    $updatedCourseUser = $this->markLearningPathCourse($company, $course, $learning_path_course, $learning_path_staff,  $course_user);
                } else {
                    //not a learning path course
                    if (!is_object($course_user)) {
                        $course_user = new Course_user();
                        $course_user->company_id = $company->id;
                        $course_user->course_id = $course->id;
                        $course_user->user_id = Auth::id();
                    }

                    $updatedCourseUser = $this->saveQuizResultToCourse($company, $course_user, $course_type);
                }
            }


            //check
            if ($updatedCourseUser->status->slug == 'uncompleted') { //no certificate
                return redirect('sf/course')->with('success', 'course submitted, no certificate given!');
            }


            //generate certificate
            if ($company->domain != "dataleum") {
                $this->generateCertificate($company, $updatedCourseUser);
            }



            return redirect('sf/course')->with('success', 'course submitted successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function companyCompleteCourse(Request $request, $company_id)
    {
        try {


            $company = Company::find($company_id);

            dd($company);


            //check if course has already been saved
            $course_users = Course_user::where('company_id', $company_id)
                ->orderBy('id', 'desc')
                ->whereNotNull('completed_date')
                ->has('status')
                ->get();



            foreach ($course_users as $item) {

                if (!is_object($item->course)) {
                    continue;
                }

                if (!is_object($item->course->course_type)) {
                    continue;
                }


                $quizResult = Quiz_result::where('course_id', $item->course_id)
                    ->where('company_id', $item->company_id)
                    ->where('user_id', $item->user_id)
                    ->has('company')
                    ->has('course')
                    ->has('user')
                    ->sum('percent');


                if ($item->course->course_type->slug == "scorm") {
                    $updatedCourseUser = markScormCourseTest($item);
                } else {
                    $updatedCourseUser = saveQuizResultToCourseTest($item);
                }

                //check
                if ($updatedCourseUser->status->slug == 'uncompleted') { //no certificate
                    continue;
                }

                //generate certificate
                generateCertificate($company, $updatedCourseUser);
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function generatePdfCertificate(Request $request, $course_user_id)
    {
        $course_user = Course_user::find($course_user_id);

        $company = $course_user->company;
        //check if file exists
        $path = base_path('public/certs/');
        $reference = 'info' . uniqid();
        $file_name = $path . $reference . '.pdf';

        $url = $company->domain . '.' . config('app.domain') . "/certview/" . $course_user->id . "?t=now";
        $certificate_path = 'certs/' . $reference . '.pdf';

        $name = PDF::loadFile($url);
        $name->setPaper('a4');
        $name->setOption('page-offset', 0);
        $name->setOrientation('landscape');
        $name->setOption('encoding', 'UTF-8');
        $name->setOption('margin-top', 0);
        $name->setOption('viewport-size', '1280x1024');
        $name->setOption('margin-bottom', 0);
        $name->save($file_name);

        dd($file_name);
        chmod($file_name, 0777);
    }

    private function markLearningPathCourse($company, $course, $learning_path_course, $learning_path_staff, $course_user)
    {
        //get course assigned date
        $learning_path_staff_date = strtotime($learning_path_staff->created_at);
        $learning_path_course_date = strtotime($learning_path_course->created_at);

        if ($learning_path_staff_date > $learning_path_course_date) {
            $assigned_date = date('Y-m-d', $learning_path_staff_date);
        } else {
            $assigned_date = date('Y-m-d', $learning_path_course_date);
        }


        if (!is_object($course_user)) {
            $course_user = new Course_user();
            $course_user->company_id = $company->id;
            $course_user->course_id = $course->id;
            $course_user->assigned_date = $assigned_date;
            $course_user->user_id = Auth::id();
            $course_user->course_assignment_type_id = Course_assignment_type::getId('learning-path');
        }




        $allQuiz = Quiz::where('course_id', $course->id)->count();

        $quizResult = Quiz_result::where('company_id', $company->id)
            ->where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->has('company')
            ->has('quiz')
            ->has('course')
            ->has('user')
            ->sum('percent');

        //        $averageScore = $quizResult / $allQuiz;

        //        if($course->passmark > $averageScore){
        //            $courseStatusID = Status::getId('uncompleted');
        //        } else {
        //            $courseStatusID = Status::getId('completed');
        //        }



        //check if course has quiz attached
        $attachedQuizCount = Quiz::where('course_id', $course_user->course_id)
            ->count();

        if ($allQuiz > 0) {
            $averageScore = $quizResult / $allQuiz;

            if ($course_user->course->passmark > $averageScore) {
                $courseStatusID = Status::getId('uncompleted');
            } else {
                $courseStatusID = Status::getId('completed');
            }
        } else {
            $averageScore = 0;
            $courseStatusID = Status::getId('uncompleted');
        }

        if ($attachedQuizCount == 0 && $allQuiz == 0) {
            $averageScore = 0;
            $courseStatusID = Status::getId('completed');
        }




        $course_user->completed_date = date('Y-m-d');
        $course_user->progress_bar = 100;
        $course_user->learning_path_id = $learning_path_course->learning_path_id;
        $course_user->learning_path_level_id = $learning_path_course->learning_path_level_id;
        $course_user->status_id = $courseStatusID;
        $course_user->passmark = $course->passmark;
        $course_user->score = $averageScore;
        $course_user->save();

        // get all the learning path course
        $lp_course = Learning_path_course::where('learning_path_id', $course_user->learning_path_id)->count();
        $completedStatusID = Status::getId('completed');
        //get numbers of courses completed by this user
        $completed_user_courses = Course_user::where("learning_path_id", $course_user->learning_path_id)->where("user_id", $course_user->user_id)->where('status_id', $completedStatusID)->count();

        $completionPercentage = ($completed_user_courses / $lp_course) * 100;

        //update the value in the learning_path_staff table
        $learning_path_staff->completion_percentage =  (int) round($completionPercentage, 0);
        $learning_path_staff->update();


        return $course_user;
    }

    private function saveQuizResultToCourse($company, $course_user, $course_type)
    {
        $allQuiz = Quiz::where('course_id', $course_user->course_id)->count();

        //THE LINES OF CODE BELOW GIVES A MARK OF 100 OVER 100 FOR COURSES THAT
        //HAS NO QUIZ ATTACHED
        if ($allQuiz == 0) {
            //check
            $course_user->progress_bar = 100;
            $course_user->completed_date = date('Y-m-d');
            $course_user->status_id = Status::getId('completed');
            $course_user->passmark = $course_user->course->passmark;
            $course_user->score = $course_user->course->passmark;
            $course_user->save();

            return $course_user;
        }

        if ($course_type == 'scorm') {
            $quizResult = Quiz_result::where('course_id', $course_user->course_id)
                ->where('company_id', $company->id)
                ->where('user_id', $course_user->user_id)
                ->has('company')
                ->has('course')
                ->has('user')
                ->sum('percent');
        } else {
            $quizResult = Quiz_result::where('course_id', $course_user->course_id)
                ->where('company_id', $company->id)
                ->where('user_id', $course_user->user_id)
                ->has('company')
                ->has('quiz')
                ->has('course')
                ->has('user')
                ->sum('percent');
        }

        //check if course has quiz attached
        //        $attachedQuizCount = Quiz::where('course_id',$course_user->course_id)->count();

        if ($allQuiz > 0) {
            $averageScore = $quizResult / $allQuiz;

            if ($course_user->course->passmark > $averageScore) {
                $courseStatusID = Status::getId('uncompleted');
            } else {
                $courseStatusID = Status::getId('completed');
            }
        } else {
            $averageScore = 0;
            $courseStatusID = Status::getId('uncompleted');
        }

        //        if($allQuiz == 0){
        //            $averageScore = 0;
        //            $courseStatusID = Status::getId('completed');
        //        }

        //check
        $course_user->progress_bar = 100;
        $course_user->completed_date = date('Y-m-d');
        $course_user->status_id = $courseStatusID;
        $course_user->passmark = $course_user->course->passmark;
        $course_user->score = $averageScore;
        $course_user->save();

        return $course_user;
    }

    private function markScormCourse($company, $slug, $course_user)
    {

        $course = Course::where('slug', $slug)->first();

        //get max score
        $max_score_model = Scorm_log::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('key', 'cmi.core.score.max')
            ->orderBy('id', 'desc')
            ->first();

        $total_mark_obtainable = 0;
        if (is_object($max_score_model)) {
            $total_mark_obtainable = $max_score_model->value;
        }

        //get user score
        $user_score = Scorm_log::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('key', 'cmi.core.score.raw')
            ->max('value');


        //get time spent
        $time_spent = Scorm_log::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('key', 'cmi.core.session_time')
            ->get();

        $unix_time = 0;
        for ($i = 0; $i < count($time_spent); $i++) {
            $item = $time_spent[$i];

            $comp_array = explode(':', $item->value);

            $req_time = substr($comp_array[0], -2);
            $newtime = $req_time . ":" . $comp_array[1] . ":" . $comp_array[2];

            $unix_time += strtotime($newtime);
        }

        $formatted_time =  date('H:i:s', $unix_time);

        try {
            $dt = new DateTime("1970-01-01 $formatted_time", new DateTimeZone('UTC'));
        } catch (\Exception $e) {
        }
        $seconds_spent = (int)$dt->getTimestamp();

        $totalObtainable = $total_mark_obtainable;
        $totalScored = $user_score;

        if ($totalScored > 0) {
            $percentScore = ($totalScored * 100) / $totalObtainable;
        } else {
            $percentScore = 0;
        }



        $result = new Quiz_result();
        $result->company_id = $company->id;
        $result->course_id = $course->id;
        $result->user_id = Auth::id();
        $result->correct = $user_score;
        $result->wrong = $total_mark_obtainable - $user_score;
        $result->score = $user_score;
        $result->total = $total_mark_obtainable;
        $result->percent = $percentScore;
        $result->save();

        if (!is_object($course_user)) {
            $course_user = new Course_user();
            $course_user->company_id = $company->id;
            $course_user->course_id = $course->id;
            $course_user->user_id = Auth::id();
        }

        $course_user = $this->saveQuizResultToCourse($company, $course_user, 'scorm');
        return $course_user;
    }

    private function generateCertificate($company, $course_user)
    {

        //get certificate type
        $certificate_type = Certificate::where('id', $company->certificate_id)->first();

        if (!is_object($certificate_type)) {
            $certificate_type = Certificate::where('slug', 'default')->first();
        }

        //check if file exists
        $path = base_path('public/certs/');
        $reference = $course_user->id . strtotime($course_user->created_at);
        $file_name = $path . $reference . '.pdf';

        $url = 'https://' . $company->domain . '.' . config('app.domain') . "/certview/" . $course_user->id . "?t=now";
        $certificate_path = 'certs/' . $reference . '.pdf';

        // Log::info($url);
        // Log::info($certificate_path);

        $certificate_user = new Certificate_user();
        $certificate_user->company_id = $company->id;
        $certificate_user->certificate_id = $certificate_type->id;
        $certificate_user->course_id = $course_user->course->id;
        $certificate_user->user_id = $course_user->user_id;
        $certificate_user->url = $url;
        $certificate_user->filename = $file_name;
        $certificate_user->path = $certificate_path;
        $certificate_user->save();

        GenerateCertificate::dispatch($certificate_user);
    }

    public function generateCertificateForUser(Request $request, $course_user_id)
    {

        $course_user = Course_user::find($course_user_id);

        $company = $course_user->company;

        //get certificate type
        $certificate_type = Certificate::where('id', $company->certificate_id)->first();

        if (!is_object($certificate_type)) {
            $certificate_type = Certificate::where('slug', 'default')->first();
        }

        //check if file exists
        $path = base_path('public/certs/');
        $reference = $course_user->id . strtotime($course_user->created_at);
        $file_name = $path . $reference . '.pdf';
        $url = $company->domain . '.' . config('app.domain') . "/certview/" . $course_user->id . "?t=now";
        $certificate_path = 'certs/' . $reference . '.pdf';


        $certificate_user = new Certificate_user();
        $certificate_user->company_id = $company->id;
        $certificate_user->certificate_id = $certificate_type->id;
        $certificate_user->course_id = $course_user->course->id;
        $certificate_user->user_id = $course_user->user_id;
        $certificate_user->url = $url;
        $certificate_user->filename = $file_name;
        $certificate_user->path = $certificate_path;
        $certificate_user->save();

        GenerateCertificate::dispatch($certificate_user);

        dd($certificate_user);
    }

    /**
     * Checks if the course is in progress for resumption
     */
    private function maybe_has_last_content($resource)
    {
        // check course tracker table
        $in_progress = CourseProgressTracker::where('course_id', $resource->course_id)->where('user_id', auth()->id())->first();

        if ($in_progress && $in_progress->is_completed == 0) {
            $resource =  Resource::where("id", $in_progress->resource_id)->first();
            $resource->progress = $in_progress->progress;

            return $resource;
        }
        return $resource;
    }

    /**
     * Mark a course as completed automatically, when the video finishes
     */
    public function completeCourseAuto(Request $request)
    {

        $validated = $request->validate([
            'resource_id' => 'required|exists:resource,id',
            'user_id' => 'required|exists:users,id'
        ]);

        try {

            if ($item = CourseProgressTracker::where('resource_id', $request->resource_id)->where('user_id', $request->user_id)->first()) {

                if ($item->is_completed == 0) {
                    //get count of videos under a course
                    $videoCount = Resource::where('company_id', $request->company_id)
                        ->where('course_id', $request->course_id)
                        ->whereNotNull('videotype_id')
                        ->count();

                    $coursePercent  = (1 / $videoCount) * 90;

                    //get course user
                    $courseUser = Course_user::where('id', $request->course_user_id)->first();

                    $courseUser->progress_bar = $coursePercent + $courseUser->progress_bar;
                    $courseUser->save();

                    $item->is_completed = true;
                    $item->save();
                }
            }
            return response()->json(['status' => 'ok']);
        } catch (\Throwable $th) {

            Log::error("Error marking course as complete. " . $th->getMessage());

            return response()->json(['status' => 'nok']);
        }
    }

    /**
     * Save course progress so we can resume from this point later
     */
    public function saveCourseProgress(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:course,id',
            'progress' => 'required',
            'resource_id' => 'required|exists:resource,id',
            'user_id' => 'required|exists:users,id'
        ]);

        try {

            if ($item = CourseProgressTracker::where('resource_id', $request->resource_id)->where('user_id', $request->user_id)->first()) {

                $resource = Resource::find($request->resource_id);
                $resource->progress = $request->progress;
                $resource->save();

                $item->progress = $request->progress;
                $item->save();
            } else {

                CourseProgressTracker::create($validated);
            }

            return response()->json(['status' => 'ok']);
        } catch (\Throwable $th) {

            Log::error("Error saving course progress. " . $th->getMessage());

            return response()->json(['status' => 'nok']);
        }
    }

    public function getCourseScore(Request $request, $slug, $user_id)
    {
        try {

            $validator = Validator::make(['slug' => $slug], [
                'slug' => 'required|exists:course,slug',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $company = Company::where('id', 96)->first();
            $course = Course::where('slug', $slug)->first();
            $complete_id = Status::getId('completed');

            //check if course has already been saved
            $complete_status = Course_user::where('course_id', $course->id)
                ->where('user_id', $user_id)
                ->where('status_id', $complete_id)
                ->orderBy('id', 'desc')
                ->first();




            if (is_object($complete_status)) {
                return redirect('sf/course')->with('success', 'course submitted earlier!');
            }

            //check if its a scorm course
            if (is_object($course->course_type)) {
                if ($course->course_type->slug == 'scorm') {
                    $this->markScormCourseTest($company, $slug, $user_id);
                }
            }

            $course_user = Course_user::where('course_id', $course->id)
                ->where('user_id', $user_id)
                ->orderBy('id', 'desc')
                ->first();


            //check if course is mapped to a learning path
            $learning_path_course = Learning_path_course::where('company_id', $company->id)
                ->where('course_id', $course->id)
                ->first();

            if (is_object($learning_path_course)) {
                //check if user is mapped to this learning path
                $learning_path_staff = Learning_path_staff::where('user_id', $user_id)
                    ->where('learning_path_id', $learning_path_course->learning_path_id)
                    ->first();

                if (is_object($learning_path_staff)) {
                    //save result into course_user

                    //get course assigned date
                    $learning_path_staff_date = strtotime($learning_path_staff->created_at);
                    $learning_path_course_date = strtotime($learning_path_course->created_at);

                    if ($learning_path_staff_date > $learning_path_course_date) {
                        $assigned_date = date('Y-m-d', $learning_path_staff_date);
                    } else {
                        $assigned_date = date('Y-m-d', $learning_path_course_date);
                    }


                    if (!is_object($course_user)) {
                        $course_user = new Course_user();
                        $course_user->company_id = $company->id;
                        $course_user->course_id = $course->id;
                        $course_user->assigned_date = $assigned_date;
                        $course_user->user_id = $user_id;
                        $course_user->course_assignment_type_id = Course_assignment_type::getId('learning-path');
                    }



                    if (is_object($course->course_type)) {
                        if ($course->course_type->slug != 'scorm') {
                            //get all quiz attached to course
                            $allQuiz = Quiz::where('course_id', $course->id)->count();

                            $quizResult = Quiz_result::where('company_id', $company->id)
                                ->where('course_id', $course->id)
                                ->where('user_id', $user_id)
                                ->has('company')
                                ->has('quiz')
                                ->has('course')
                                ->has('user')
                                ->sum('percent');

                            $averageScore = $quizResult / $allQuiz;
                        } else {

                            $averageScore = Quiz_result::where('company_id', $company->id)
                                ->where('course_id', $course->id)
                                ->where('user_id', $user_id)
                                ->has('company')
                                ->has('quiz')
                                ->has('course')
                                ->has('user')
                                ->sum('percent');
                        }
                    }

                    if ($course->passmark > $averageScore) {
                        $courseStatusID = Status::getId('uncompleted');
                    } else {
                        $courseStatusID = Status::getId('completed');
                    }



                    dd($course->passmark . " -- " . $averageScore);
                    //                    $course_user->completed_date = date('Y-m-d');
                    //                    $course_user->progress_bar = 100;
                    //                    $course_user->learning_path_id = $learning_path_course->learning_path_id;
                    //                    $course_user->learning_path_level_id = $learning_path_course->learning_path_level_id;
                    //                    $course_user->status_id = $courseStatusID;
                    //                    $course_user->passmark = $course->passmark;
                    //                    $course_user->score = $averageScore;
                    //                    $course_user->save();

                }
            } else {

                if (!is_object($course_user)) {
                    $course_user = new Course_user();
                    $course_user->company_id = $company->id;
                    $course_user->course_id = $course->id;
                    $course_user->user_id = $user_id;
                }

                $allQuiz = Quiz::where('course_id', $course->id)->count();



                //check if user has passed the course
                if (is_object($course->course_type)) {
                    if ($course->course_type->slug != 'scorm') {
                        //get all quiz attached to course
                        $allQuiz = Quiz::where('course_id', $course->id)->count();

                        $quizResult = Quiz_result::where('company_id', $company->id)
                            ->where('course_id', $course->id)
                            ->where('user_id', $user_id)
                            ->has('company')
                            ->has('quiz')
                            ->has('course')
                            ->has('user')
                            ->sum('percent');

                        if ($allQuiz > 0) {
                            $averageScore = $quizResult / $allQuiz;
                        } else {
                            $averageScore = 0;
                        }
                    } else {

                        $averageScore = Quiz_result::where('company_id', $company->id)
                            ->where('course_id', $course->id)
                            ->where('user_id', $user_id)
                            ->has('company')
                            ->has('quiz')
                            ->has('course')
                            ->has('user')
                            ->sum('percent');
                    }
                }

                if ($allQuiz > 0) {

                    if ($course->passmark > $averageScore) {
                        $courseStatusID = Status::getId('uncompleted');
                    } else {
                        $courseStatusID = Status::getId('completed');
                    }
                } else {
                    $courseStatusID = Status::getId('completed');
                }

                dd($course->passmark . " -- " . $averageScore);


                //check
                //                $course_user->progress_bar = 100;
                //                $course_user->completed_date = date('Y-m-d');
                //                $course_user->status_id = $courseStatusID;
                //                $course_user->passmark = $course->passmark;
                //                $course_user->score = $averageScore;
                //                $course_user->save();
            }

            //check
            //generate certificate
            //get certificate type
            //            if(is_object($company->certificate)){
            //                $certificate_type = $company->certificate;
            //            } else {
            //                $certificate_type = Certificate::where('slug','default')->first();
            //            }

            //load certificate

            //check if file exists
            //            $path = base_path('public/certs/');
            //            $reference = $course_user->id.strtotime($course_user->created_at);
            //            $file_name = $path.$reference.'.pdf';
            //            $url = "https://davtonlms.com/certview/".$course_user->id."?t=now";
            //            $certificate_path = 'certs/'.$reference.'.pdf';
            //            if(!is_file($file_name)){
            //                PDF::loadFile($url)->save($file_name);
            //                chmod($file_name,0777);
            //            }
            //            //generate pdf
            //
            //
            //            //save pdf path in model
            //            $certificate_user = new Certificate_user();
            //            $certificate_user->company_id = $company->id;
            //            $certificate_user->certificate_id = $certificate_type->id;
            //            $certificate_user->course_id = $course->id;
            //            $certificate_user->user_id = $course_user->user_id;
            //            $certificate_user->path = $certificate_path;
            //            $certificate_user->save();
            //
            //
            //            //send certificate pdf to user email
            //            $user = Auth::user();
            //            $mail = new Mail;
            //            $mail->subject = 'Certificate of Completion';
            //            $mail->to = $user->email;
            //            $message = "Hello ".$user->firstname.' '.$user->lastname.",<br>";
            //            $message .= "You have just completed a course on ".$company->name." LMS, see certificate attached below...<br><br>";
            //            $message .= "Course: ".$course->name." <br>";
            //
            //
            //            $mail->content = $message;
            //            $mail->template = $file_name;
            //            $mail->save();
            //
            //            SendAttachment::dispatch($mail);

            return redirect('sf/course')->with('success', 'course submitted successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function pdfview(Request $request, $course_user_id)
    {
        try {

            $company = $request->tenant;

            $course_user = Course_user::where('id', $course_user_id)
                ->where('user_id', Auth::id())
                ->orderBy('id', 'desc')
                ->first();

            //get certificate type
            if (is_object($company->certificate)) {
                $certificate_type = $company->certificate;
            } else {
                $certificate_type = Certificate::where('slug', 'default')->first();
            }

            //check if file exists
            $path = base_path('public/certs/');
            $reference = $course_user->id . strtotime($course_user->created_at);
            $file_name = $path . $reference . '.pdf';
            $url = $company->domain . '.' . config('app.domain') . "/certview/" . $course_user->id . "?t=now";
            $certificate_path = 'certs/' . $reference . '.pdf';
            if (!is_file($file_name)) {
                PDF::loadFile($url)->save($file_name);
                chmod($file_name, 0777);
            }
            //generate pdf
            return response()->download(public_path($certificate_path));
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function markScormCourseTest($company, $slug, $user_id)
    {

        $course = Course::where('slug', $slug)->first();

        //get max score
        $max_score_model = Scorm_log::where('course_id', $course->id)
            ->where('user_id', $user_id)
            ->where('key', 'cmi.core.score.max')
            ->orderBy('id', 'desc')
            ->first();

        $total_mark_obtainable = 0;
        if (is_object($max_score_model)) {
            $total_mark_obtainable = $max_score_model->value;
        }

        //get user score
        $user_score = Scorm_log::where('course_id', $course->id)
            ->where('user_id', $user_id)
            ->where('key', 'cmi.core.score.raw')
            ->max('value');


        //get time spent
        $time_spent = Scorm_log::where('course_id', $course->id)
            ->where('user_id', $user_id)
            ->where('key', 'cmi.core.session_time')
            ->get();

        $unix_time = 0;
        for ($i = 0; $i < count($time_spent); $i++) {
            $item = $time_spent[$i];

            $comp_array = explode(':', $item->value);

            $req_time = substr($comp_array[0], -2);
            $newtime = $req_time . ":" . $comp_array[1] . ":" . $comp_array[2];

            $unix_time += strtotime($newtime);
        }

        $formatted_time =  date('H:i:s', $unix_time);

        try {
            $dt = new DateTime("1970-01-01 $formatted_time", new DateTimeZone('UTC'));
        } catch (\Exception $e) {
        }
        $seconds_spent = (int)$dt->getTimestamp();

        $totalObtainable = $total_mark_obtainable;
        $totalScored = $user_score;

        if ($totalScored > 0) {
            $percentScore = ($totalScored * 100) / $totalObtainable;
        } else {
            $percentScore = 0;
        }



        $result = new Quiz_result();
        $result->course_id = $course->course_id;
        $result->user_id = $user_id;
        $result->correct = $user_score;
        $result->wrong = $total_mark_obtainable - $user_score;
        $result->score = $user_score;
        $result->total = $total_mark_obtainable;
        $result->percent = $percentScore;
        $result->save();
    }

    public function completeScormCourse(Request $request, $slug)
    {
        try {

            $validator = Validator::make(['slug' => $slug], [
                'slug' => 'required|exists:course,slug',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $company = $request->tenant;
            $course = Course::where('slug', $slug)->first();
            $complete_id = Status::getId('completed');

            //check if course has already been saved
            $complete_status = Course_user::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('status_id', $complete_id)
                ->first();

            if (is_object($complete_status)) {
                return redirect('sf/course')->with('success', 'course submitted earlier!');
            }

            //get max score
            $max_score_model = Scorm_log::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('key', 'cmi.core.score.max')
                ->orderBy('id', 'desc')
                ->first();


            if (is_object($max_score_model)) {
                $total_mark_obtainable = $max_score_model->value;
            }

            //get user score
            $user_score = Scorm_log::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('key', 'cmi.core.score.raw')
                ->max('value');


            //get time spent
            $time_spent = Scorm_log::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->where('key', 'cmi.core.session_time')
                ->get();

            $unix_time = 0;
            for ($i = 0; $i < count($time_spent); $i++) {
                $item = $time_spent[$i];

                $comp_array = explode(':', $item->value);

                $req_time = substr($comp_array[0], -2);
                $newtime = $req_time . ":" . $comp_array[1] . ":" . $comp_array[2];

                $unix_time += strtotime($newtime);
            }

            $formatted_time =  date('H:i:s', $unix_time);

            $dt = new DateTime("1970-01-01 $formatted_time", new DateTimeZone('UTC'));
            $seconds_spent = (int)$dt->getTimestamp();


            $result = new Quiz_result();
            $result->course_id = $course->course_id;
            $result->user_id = Auth::id();
            $result->correct = $user_score;
            $result->wrong = $total_mark_obtainable - $user_score;
            $result->score = $user_score;
            $result->total = $total_mark_obtainable;
            $result->save();


            $course_user = Course_user::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->first();

            //check if course is mapped to a learning path
            $learning_path_course = Learning_path_course::where('company_id', $company->id)
                ->where('course_id', $course->id)
                ->first();

            if (is_object($learning_path_course)) {
                //check if user is mapped to this learning path
                $learning_path_staff = Learning_path_staff::where('user_id', Auth::id())
                    ->where('learning_path_id', $learning_path_course->learning_path_id)
                    ->first();

                if (is_object($learning_path_staff)) {
                    //save result into course_user

                    if (!is_object($course_user)) {
                        $course_user = new Course_user();
                        $course_user->company_id = $company->id;
                        $course_user->course_id = $course->id;
                        $course_user->user_id = Auth::id();
                        $course_user->course_assignment_type_id = Course_assignment_type::getId('learning-path');
                    }


                    $course_user->learning_path_id = $learning_path_course->learning_path_id;
                    $course_user->learning_path_level_id = $learning_path_course->learning_path_level_id;
                    $course_user->status_id = Status::getId('completed');
                    $course_user->save();
                } else {

                    if (!is_object($course_user)) {
                        $course_user = new Course_user();
                        $course_user->company_id = $company->id;
                        $course_user->course_id = $course->id;
                        $course_user->user_id = Auth::id();
                    }

                    $course_user->status_id = Status::getId('completed');
                    $course_user->save();
                }
            } else {

                if (!is_object($course_user)) {
                    $course_user = new Course_user();
                    $course_user->company_id = $company->id;
                    $course_user->course_id = $course->id;
                    $course_user->user_id = Auth::id();
                }

                $course_user->status_id = Status::getId('completed');
                $course_user->save();
            }

            //generate certificate
            //get certificate type
            if (is_object($company->certificate)) {
                $certificate_type = $company->certificate;
            } else {
                $certificate_type = Certificate::where('slug', 'default')->first();
            }

            //load certificate

            //check if file exists
            $path = base_path('public/certs/');
            $reference = $course_user->id . strtotime($course_user->created_at);
            $file_name = $path . $reference . '.pdf';
            $url = "https://davtonlms.com/certview/" . $course_user->id;
            $certificate_path = 'certs/' . $reference . '.pdf';
            if (!is_file($file_name)) {
                PDF::loadFile($url)->save($file_name);
                chmod($file_name, 0777);
            }
            //generate pdf


            //save pdf path in model
            $certificate_user = new Certificate_user();
            $certificate_user->company_id = $company->id;
            $certificate_user->certificate_id = $certificate_type->id;
            $certificate_user->course_id = $course->id;
            $certificate_user->user_id = $course_user->user_id;
            $certificate_user->path = $certificate_path;
            $certificate_user->save();


            //send certificate pdf to user email
            $user = Auth::user();
            //send email
            $mail = new Mail;
            $mail->subject = 'Certificate of Completion';
            $mail->to = $user->email;
            $mail->company_id = $company->id;

            $message = "Hello " . $user->firstname . ' ' . $user->lastname . ",<br>";
            $message .= "You have just completed a course on " . $company->name . " LMS, see certificate attached below...<br><br>";
            $message .= "Course: " . $course->name . " <br>";


            $mail->content = $message;
            $mail->template = $file_name;
            $mail->save();

            SendAttachment::dispatch($mail);

            return redirect('sf/course')->with('success', 'course submitted successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function rateCourse(Request $request, $course_id)
    {
        try {

            $validator = Validator::make(['course_id' => $course_id], [
                'course_id' => 'required|exists:course,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $this->data['company'] = $company = $request->tenant;
            $this->data['course'] = $course = Course::find($course_id);

            //check if course has already been rated by user
            $course_rating = Course_rating::where('course_id', $course->id)
                ->where('user_id', Auth::id())
                ->first();

            if (is_object($course_rating)) {
                //update rating
                $course_rating->rate = $request->input('star');
            } else {
                $course_rating = new Course_rating();
                $course_rating->course_id = $course->id;
                $course_rating->user_id = Auth::id();
                $course_rating->rate = $request->input('star');
            }

            $course_rating->save();

            return redirect('sf/course')->with('success', 'course rated successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function certview(Request $request, $course_user_id)
    {
        try {

            $validator = Validator::make(['id' => $course_user_id], [
                'id' => 'required|exists:course_user,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $this->data['course_user'] = $course_user = Course_user::find($course_user_id);

            $this->data['user'] = $user = $course_user->user;
            $this->data['started_date'] = $course_user->start_date ? date('F d, Y', strtotime($course_user->start_date)) : null;

            //check if course has already been saved
            $this->data['course'] =  $course = $course_user->course;
            if (isset($_GET['t'])) {
                if ($_GET['t'] == 'now') {
                    $this->data['completed_date'] = date('F d,  Y');
                }
            } else {
                $this->data['completed_date'] = date('F d,  Y', strtotime($course_user->completed_date));
            }

            $this->data['company'] = $company = $course_user->company;

            if (is_object($company->certificate)) {
                $certificate_type = $company->certificate;
            } else {
                $certificate_type = Certificate::where('slug', 'default')->first();
            }

            $certificate_path = $certificate_type->path;
            // $certificate_path = "certificate/firs";


            if (is_object($course->company)) {
                //custom course
                $certificate_path = $certificate_type->path . "_custom";
            }

            if ($company->domain == "armacademy") {
                // $certificate_path = "certificate/accion";
                $certificate_path = "certificate/firs";
            }

            if ($company->domain == "ihatch") {
                $certificate_path = "certificate/ihatch";
            }

            if ($company->domain == "accionmfb") {
                $certificate_path = "certificate/accion";
            }

            if ($company->domain == "learning") {
                $certificate_path = "certificate/firs";
            }

            if ($company->domain == 'eonsfleet') {
                $certificate_path = "certificate/accion";
            }

            if ($company->domain == "test") {
                $certificate_path = "certificate/accion";
            }

            return view($certificate_path)->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function tmscertview(Request $request, $staff_id,)
    {
        try {

            $validator = Validator::make(['id' => $staff_id], [
                'id' => 'required|exists:training_calender_staff,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $training_calender_staff = TrainingCalenderStaff::find($staff_id);
            $this->data['training'] = $training = $training_calender_staff->training;

            $this->data['started_date'] = date('F d, Y');
            $this->data['completed_date'] = date('F d,  Y');
            $this->data['started_date'] = date('d F, Y');

            $this->data['user'] = $user = $training_calender_staff->users;

            //check if course has already been saved
            $this->data['course'] = (object) [
                'name' => $training->title,
            ];


            $this->data['company'] = $company = $training_calender_staff->trainingCalender->company;

            if (is_object($company->physicalcertificate)) {
                $certificate_type = $company->physicalcertificate;
            } else {
                $certificate_type = Certificate::where('slug', 'default')->first();
            }

            $certificate_path = $certificate_type->path;

            if (is_object($company)) {
                $certificate_path = $certificate_type->path . "_custom";
            }

            if ($company->domain == "armacademy") {
                // $certificate_path = "certificate/accion";
                $certificate_path = "certificate/arm";
            }
            if ($company->domain == "ihatch") {
                $certificate_path = "certificate/ihatch";
            }
            if ($company->domain == "accionmfb") {
                $certificate_path = "certificate/accion";
            }

            if ($company->domain == "learning") {
                $certificate_path = "certificate/firs";
            }

            if ($company->domain == "test") {
                $certificate_path = "certificate/accion";
            }

            return view($certificate_path)->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function certhrview(Request $request, $certificate_user_id)
    {
        try {

            $validator = Validator::make(['id' => $certificate_user_id], [
                'id' => 'required|exists:certificate_user,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $certificate_user = Certificate_user::find($certificate_user_id);

            $course_user = Course_user::where('course_id', $certificate_user->course_id)
                ->where('user_id', $certificate_user->user_id)
                ->first();

            $this->data['user'] = $user = $course_user->user;

            //check if course has already been saved
            $this->data['course']  = $course = $course_user->course;

            $this->data['company'] = $company = $course_user->company;
            $this->data['started_date'] = $course_user->start_date ? date('d F,', strtotime($course_user->start_date)) : null;
            $this->data['completed_date'] = date('F d,  Y', strtotime($certificate_user->created_at));
            // $this->data['completed_date'] = date('F d,  Y', strtotime($course_user->completed_date));
            $this->data['started_date'] = $course_user->start_date ? date('F d, Y', strtotime($course_user->start_date)) : null;


            if (is_object($company->certificate)) {
                $certificate_type = $company->certificate;
            } else {
                $certificate_type = Certificate::where('slug', 'default')->first();
            }


            $certificate_path = $certificate_type->path;

            if (is_object($course->company)) {
                //custom course
                $certificate_path = $certificate_type->path . "_custom";
            }


            if ($company->domain == "armacademy") {
                $certificate_path = "certificate/arm";
                // $certificate_path = "certificate/accion";
            }
            if ($company->domain == "ihatch") {
                $certificate_path = "certificate/ihatch";
            }

            if ($company->domain == "accionmfb") {
                $certificate_path = "certificate/accion";
            }

            if ($company->domain == 'firs') {
                $certificate_path = "certificate/firs";
            }

            if ($company->domain == "eonsfleet") {
                $certificate_path = "certificate/firs";
            }

            return view($certificate_path)->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function takeQuiz(Request $request,  $quiz_id, $course_user_id, $slug)
    {
        try {

            $validator = Validator::make(['quiz_id' => $quiz_id, 'course_user_id' => $course_user_id, 'slug' => $slug], [
                'quiz_id' => 'required|exists:quiz,id',
                'course_user_id' => 'required|exists:course_user,id',
                'slug' => 'required'
            ]);

            if ($validator->fails()) {
                return back()->with('error', implode(",", $validator->messages()->all()));
            }

            $this->data['company'] = $company = $request->tenant;
            $this->data['quiz'] = $quiz = Quiz::find($quiz_id);
            $course = Course::find($quiz->course_id);

            //get quiz attempt for user
            $quiz_attempt = Quiz_result::where('user_id', Auth::id())
                ->where('course_user_id', $course_user_id)
                ->where('quiz_id', $quiz->id)
                ->count();

            $this->data['allowed_quiz_attempt'] = $course->quiz_attempt;
            $this->data['quiz_attempt'] = $quiz_attempt;
            $this->data['passmark']     = $course->passmark;
            $this->data['course_user_id'] = $course_user_id;

            //            $this->data['url'] = 'sf/course/play/'.$course->slug;url()->previous();
            $this->data['url'] = url()->previous();

            //            dd($this->data['url']);

            if ($quiz_attempt == $course->quiz_attempt) {
                return back()->with('success', 'Quiz attempt reached');
            }

            //get quiz
            $this->data['user_id'] = Auth::id();
            $this->data['quiz_id'] = $quiz->id;
            $this->data['course_id'] = $quiz->course_id;
            $this->data['module_id'] = $quiz->module_id;
            $this->data['topic_id'] = $quiz->topic_id;

            $questions = $quiz->questions;

            if (!is_object($questions)) {
                return back()->with('error', 'quiz has no questions attached');
            }

            $questionArray = array();

            $this->data['duration'] = $quiz->duration;

            foreach ($questions as $item) {
                $holdArray["question"] = trimQuiz($item->question);
                $holdArray["choices"] = array();

                if (is_object($item->option('option_a'))) {
                    array_push($holdArray["choices"], trimQuiz($item->option('option_a')->value));
                }

                if (is_object($item->option('option_b'))) {
                    array_push($holdArray["choices"], trimQuiz($item->option('option_b')->value));
                }

                if (is_object($item->option('option_c'))) {
                    array_push($holdArray["choices"], trimQuiz($item->option('option_c')->value));
                }

                if (is_object($item->option('option_d'))) {
                    array_push($holdArray["choices"], trimQuiz($item->option('option_d')->value));
                }

                if (is_object($item->answer)) {
                    $holdArray["correctAnswer"] = trimQuiz($item->answer->value);
                } else {
                    $holdArray["correctAnswer"] = '';
                }


                array_push($questionArray, $holdArray);
            }

            $this->data['script'] = $questionArray;

            return view('staff.course.take_quiz')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function markCourseCompleteFCMB(Request $request)
    {
        try {

            $staffids = '18578,12444,18539,8928,18522,18496,18420,17098,16792,16788,17836,';
            $staffids .= '16794,16635,16050,16027,16026,16019,16000,15593,15563,14101,14084,';
            $staffids .= '14035,13840,13768,12860,12265,11986,11956,11590,11138,11094,10865,';
            $staffids .= '8978,8836,8751,8352,7462,6200,5201,17575,16538,16287,16130,16105,16023,';
            $staffids .= '15819,13477,13468,13250,12825,12716,12712,12152,11805,10274,10258,9617,';
            $staffids .= '9295,9256,8997,8491,8448,8044,7076,6882,5861,5571,4515,4189,3583,3424,2854,';
            $staffids .= '13627,13012,12152,12927,12444,10371,9617,6778,7523,15941,7169,8735,3948,';
            $staffids .= '13020,9395,14124,16023,15534,2279';

            $staffid_array = explode(',', $staffids);

            $user_array = array();
            foreach ($staffid_array as $sid) {
                $user_id = User::where('staffid', $sid)->first()->id;

                array_push($user_array, $user_id);
            }


            //            Course_user::whereIn('user_id', $user_array)
            //                ->where('score','>','74')
            //                ->update(['status_id' => 10]);

            dd($user_array);


            return response()->json(array('status' => true), 201);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function saveQuiz(Request $request)
    {
        try {

            $company = $request->tenant;
            $course_id = $request->input('course_id');
            $allowed_attempt = $request->input('allowed_attempt');
            $passmark = $request->input('passmark');
            $course_user_id = $request->input('course_user_id');
            $user_id = $request->input('user_id');
            $quiz_id = $request->input('quiz_id');
            $user = User::find($user_id);

            //get number of quizzes attempted
            $currentQuizAttempt = Quiz_result::where('user_id', $user_id)
                ->where('quiz_id', $quiz_id)
                ->count();

            $course_user = Course_user::where('id', $course_user_id)->first();

            if ($currentQuizAttempt == 0) {
                //this is the first quiz attempt, set progress bar to 75
                if (is_object($course_user)) {
                    //                    $course_user->progress_bar = 75;
                    //                    $course_user->status_id = Status::getId('uncompleted');
                    //                    $course_user->save();
                }
            }

            $result = new Quiz_result();

            $totalObtainable = $request->input('score') + $request->input('wrong');
            $totalScored = $request->input('score');

            $percentScore = ($totalScored * 100) / $totalObtainable;



            $result->quiz_id = $request->input('quiz_id');
            $result->course_id = $course_id;
            $result->course_user_id = $course_user_id;
            $result->module_id = $request->input('module_id');
            $result->topic_id = $request->input('topic_id');
            $result->company_id = $user->company_id;
            $result->department_id = $user->department_id;
            $result->active = 1;
            $result->user_id = $user_id;
            $result->correct = $totalScored;
            $result->wrong = $request->input('wrong');
            $result->score = $totalScored;
            $result->total = $totalObtainable;
            $result->percent = $percentScore;
            $result->save();

            //update previous quiz attempt active field to 0
            Quiz_result::where('course_user_id', $course_user_id)
                ->where('quiz_id', $request->input('quiz_id'))
                ->where('id', '!=', $result->id)
                ->update(['active' => 0]);


            //check if quiz_attempt is equal to allowed_attempt
            //            $userAttempt = Quiz_result::where('course_user_id',$course_user_id)->where('quiz_id',$quiz_id)->count();
            $userAttempt = $currentQuizAttempt + 1;
            if (($userAttempt < $allowed_attempt) && ($passmark > $percentScore)) {
                return response()->json(array('status' => true), 200);
            }

            //get all course quizes
            $quizzes = Quiz::where('course_id', $result->course_id)->get();

            $courseStatus = false;
            foreach ($quizzes as $item) {
                //get each quiz_attempt
                $quiz_attempt = Quiz_result::where('course_user_id', $course_user_id)
                    ->where('quiz_id', $item->id)
                    ->where('active', 1)
                    ->count();

                if ($quiz_attempt > 0) {

                    $courseStatus = true;
                } else {
                    $courseStatus = false;
                    break;
                }
            }

            if ($courseStatus == true) {
                //save user's complete status
                $updatedCourseUser = saveQuizResultToCourse($course_user);

                //check
                if ($updatedCourseUser->status->slug == 'uncompleted') { //no certificate
                    return response()->json(array('status' => true), 201);
                }


                generateCertificate($company, $course_user);
            }

            return response()->json(array('status' => true), 201);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function library(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;
            $this->data['title'] = 'Course Library';

            $user_id = Auth::id();
            //            $query_data = $query_data->whereRaw( MATCH (title,content) AGAINST ('$searchTerm' IN BOOLEAN MODE)");
            if (isset($_GET['ctype']) || isset($_GET['s']) || isset($_GET['cctype'])) {
                if (isset($_GET['ctype'])) {
                    if ($_GET['ctype'] == "self") {
                        $this->data['courses'] = Course_company::where('company_id', $company->id)
                            ->whereHas('Course', function ($q) {
                                $q->where('staff_enrollment', '1');
                            })
                            ->has('course')
                            ->has('company')
                            ->groupBy('course_id')
                            ->paginate($this->page_count);
                    }

                    if ($_GET['ctype'] == "request") {
                        $this->data['courses'] = Course_company::where('company_id', $company->id)
                            ->whereHas('Course', function ($q) {
                                $q->whereNull('staff_enrollment');
                            })
                            ->has('course')
                            ->has('company')
                            ->groupBy('course_id')
                            ->paginate($this->page_count);
                    }
                }

                if (isset($_GET['s'])) {
                    if ($_GET['s'] != "") {
                        //here
                        $searchTerm = $_GET['s'];
                        $this->data['courses'] = Course_company::where('company_id', $company->id)
                            ->whereHas('Course', function ($q) use ($searchTerm) {
                                $q->whereRaw("MATCH (`name`,`description`) AGAINST ('" . $searchTerm . "')");
                            })
                            ->has('course')
                            ->has('company')
                            ->groupBy('course_id')
                            ->paginate($this->page_count);
                    }
                }

                if (isset($_GET['cctype'])) {
                    if ($_GET['cctype'] != "") {
                        $this->data['courses'] = Course_company::where('company_id', $company->id)
                            ->whereHas('Course', function ($q) {
                                $q->where('category_id', $_GET['cctype']);
                            })
                            ->has('course')
                            ->has('company')
                            ->groupBy('course_id')
                            ->paginate($this->page_count);
                    }
                }


                //get courses already mapped to user
                $course_user = Course_user::where('user_id', $user_id)
                    ->where('status_id', '!=', Status::getId('in-progress'))
                    ->where('status_id', '!=', Status::getId('not-started'))
                    ->get()
                    ->pluck('course_id')
                    ->toArray();

                //get courses already mapped to user.
                $course_request = Course_request::where('user_id', $user_id)
                    ->get()
                    ->pluck('course_id')
                    ->toArray();

                $this->data['course_pool'] = array_merge($course_user, $course_request);
            } else {
                $this->data['courses'] = Course_company::where('company_id', $company->id)
                    ->has('course')
                    ->has('company')
                    ->groupBy('course_id')
                    ->paginate($this->page_count);

                //get courses already mapped to user
                $course_user = Course_user::where('user_id', $user_id)
                    ->where('status_id', '!=', Status::getId('in-progress'))
                    ->where('status_id', '!=', Status::getId('not-started'))
                    ->get()
                    ->pluck('course_id')
                    ->toArray();

                //get courses already mapped to user.
                $course_request = Course_request::where('user_id', $user_id)
                    ->get()
                    ->pluck('course_id')
                    ->toArray();

                $this->data['course_pool'] = array_merge($course_user, $course_request);
            }



            return view('staff.course.library')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function requestCourse(Request $request, $course_id)
    {
        try {

            $company = $request->tenant;
            $user_id = Auth::id();

            $course = Course::find($course_id);
            $userName = Auth::user()->firstname . ' ' . Auth::user()->lastname;
            $email = $company->email;

            $course_request = new Course_request();
            $course_request->course_id = $course_id;
            $course_request->user_id = $user_id;
            $course_request->company_id = $company->id;
            $course_request->save();

            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
            if ($company->url != "") {
                $loginUrl = $company->url . '/login';
            }


            if ($course_request) {
                //send mail to company
                $msg = Emailcontent::getContent('course-request');
                $msg = str_replace('{{courseName}}', $course->name, $msg);
                $msg = str_replace('{{userName}}', $userName, $msg);
                $msg = str_replace('{{requestDate}}', date('Y-m-d'), $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);

                $mail = new Mail;
                $mail->subject = 'Course Request';
                $mail->to = $email;
                $mail->company_id = $company->id;
                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);


                session(['success' => 'Request sent to Company Admin']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function enrollCourse(Request $request, $course_id)
    {
        try {

            $company = $request->tenant;
            $user_id = Auth::id();

            $course = Course::find($course_id);

            if (!is_object($course)) {
                return redirect('sf/course/library')->with('error', 'course is not valid');
            }

            $is_exist = Course_user::where('user_id', $user_id)
                ->where('course_id', $course_id)
                ->where('company_id', $company->id)
                ->whereNull('visible')
                ->first();

            if (is_object($is_exist)) {
                return redirect('sf/course/library')->with('error', 'course already assiged to you');
            }

            $course_user = new Course_user();
            $course_user->course_id = $course_id;
            $course_user->user_id = $user_id;
            $course_user->company_id = $company->id;
            $course_user->course_mode_id = CourseMode::getId('self-enrolled');
            $course_user->course_assignment_type_id = Course_assignment_type::getId('self-enrollment');
            $course_user->save();

            return redirect('sf/course/library')->with('success', 'course enrolled successfully!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function detailCourse(Request $request, $slug)
    {
        try {

            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::where('slug', $slug)->first();
            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return back();
            }

            $this->data['modules'] = $course->modules;

            $this->data['preview_page'] = 'yes';

            //get first course module
            $module = $course->modules()->orderBy('position', 'asc')->first();

            if (is_object($module)) {
                if (is_object($module->topics)) {
                    //get first module's topic
                    $topic = $module->topics()->first();

                    if (is_object($topic)) {
                        //get topic's primary content
                        $primary_content = $topic->pryResource;

                        if (is_object($primary_content)) {
                            $this->data['primary_content'] = $primary_content;
                        } else {
                            $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                        }
                    }
                } else {
                    $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                }
            } else {
                //                session(['error'=>'Course has no modules yet']);
                //                return back();
            }

            return view('staff.course.course_detail')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function generateCompletedCoursePdfCertAsync(Request $request)
    {
        try {
            if (!$request->ajax()) {
                return response()->json(['message' => 'Invalid request'], 400);
            }

            $company = $request->tenant;
            
            $validator = Validator::make($request->all(), [
                'course_user_id' => 'required|numeric',
                'slug' => 'required|string',
                'type' => 'sometimes|string'
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => $validator->messages()->first()], 422);
            }

            $validated = $validator->validated();
            $type = $validated['type'] ?? null;
            $courseUserId = $validated['course_user_id'];

            $completeStatusId = Status::getId('completed');


            $courseUser = Course_user::where([
                'id' => $courseUserId,
                'user_id' => Auth::id(),
                'status_id' => $completeStatusId,
            ])->orderByDesc('id')
                ->has('status')
                ->first();

            // return $courseUser->toArray();
            if (!$courseUser) {
                return response()->json([
                    'message' => 'Record not found, kindly complete your course',
                    'status' => 'error'
                ], 404);
            }

            $certificate = Certificate_user::where([
                'course_id' => $courseUser->course_id,
                'user_id'   => Auth::id()
            ])->orderByDesc('created_at')
                ->first();

            // return $certificate->toArray();

            // If no certificate exists or forced regeneration
            if (!$certificate || $type === 'regenerate') {
                $this->generateCertificate($company, $courseUser);
                // if ($certificate) {
                //     GenerateCertificate::dispatch($certificate);
                // } else {
                //     // Consider passing courseUser ID or object if needed in job
                //     // GenerateCertificate::dispatchNow($courseUser);
                // }

                return response()->json([
                    'message' => 'Certificate generation started',
                    'status' => 'processing',
                    'url' => getCertLink($courseUser->id, $courseUser->created_at)
                ], 202);
            }

            // Validate file existence
            $certPath = base_path('public/' . $certificate->path);

            if (!file_exists($certPath)) {
                // dd($certPath);
                GenerateCertificate::dispatch($certificate);

                return response()->json([
                    'message' => 'Certificate file not found, regenerating...',
                    'status' => 'processing',
                    'url' => getCertLink($courseUser->id, $courseUser->created_at)
                ], 202);
            }

            // Certificate exists
            return response()->json([
                'status' => 'success',
                'type' => 'exist',
                'url' => getCertLink($courseUser->id, $courseUser->created_at)
            ]);
        } catch (\Throwable $th) {
            report($th); // Optional: log exception
            return response()->json([
                'message' => 'An error occurred while generating certificate',
                'status' => 'error'
            ], 500);
        }
    }
}
