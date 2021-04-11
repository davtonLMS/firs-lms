<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_group;
use App\Models\Course_rating;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Device;
use App\Models\Group_staff;
use App\Models\Quiz;
use App\Models\Quiz_result;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HrReportController extends Controller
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
        $this->data['j'] = setRow($this->page_count);
        $this->data['pagename'] = 'reports';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

//            $this->data['report_staff_page'] = 'yes';

            $this->data['subscription'] = $company->currentSubscription();

            if(is_object($this->data['subscription'])){
                $this->data['plan'] = $this->data['subscription']->plan;
            } else {
                $this->data['plan'] = null;
            }

            //get all company courses
            $this->data['company_courses'] = Course_company::where('company_id',$company->id)->with('course')->has('course')->get();
            $this->data['departments'] = Department::where('company_id',$company->id)->get();

//            $staff_role_id = Role::getId('staff');
//            $hr_role_id = Role::getId('hr');
//            $active_id = Status::getId('active');
//            $inactive_id = Status::getId('inactive');


            $this->data['davton_course_count'] = Course_company::where('company_id',$company->id)
                ->whereNotNull('license_count')
                ->count();

            $this->data['custom_course_count'] = Course::where('company_id',$company->id)
                ->count();


            $this->data['title'] = 'Manage Company Reports';

            $this->data['reportpage'] = 'yes';



//
//            if(isset($_GET['fromDate']) && isset($_GET['toDate'])) {
//
//                $this->getFiteredReportData($_GET, $company);
//            } else {
                $this->getReportData($company);
//            }



            $staffRecords = User::where('company_id',$company->id);

            if(isset($_GET['fromDate']) && isset($_GET['toDate'])){
                if(!empty($_GET['fromDate']) && !empty($_GET['toDate']))
                    $staffRecords->whereBetween('created_at',[$_GET['fromDate'], $_GET['toDate']]);
            }


            $staffs = $staffRecords->get();

            $complete_status_id = Status::getId('complete');
            $incomplete_status_id = Status::getId('incomplete');

            $courseStaffs = array();
            for($i=0; $i<count($staffs); $i++)
            {
                $item = $staffs[$i];

                    $array['i'] = $i+1;
                    $array['id'] = $item->id;
                    $array['user_name'] = $item->firstname.' '.$item->lastname;
                    $array['department'] = is_object($item->department) ? $item->department->name : '';
                    $array['gender'] = is_object($item->gender) ? $item->gender->name : '';
                    $array['courses_assigned'] = Course_user::where('company_id',$company->id)
                        ->where('user_id',$item->id)
                        ->count();
                    $array['completed_courses'] = Course_user::where('company_id',$company->id)
                        ->where('user_id',$item->id)
                        ->where('status_id',$complete_status_id)
                        ->count();
                    $array['incomplete_courses'] = Course_user::where('company_id',$company->id)
                        ->where('user_id',$item->id)
                        ->where('status_id',$incomplete_status_id)
                        ->count();

                    $array['created_at'] = $item->created_at;

                    $quiz_results = Quiz_result::where('company_id', $company->id)
                        ->where('user_id',$item->id)
                        ->has('company')
                        ->has('quiz')
                        ->has('course')
                        ->has('user')
                        ->orderBy('percent','desc')
                        ->groupBy('quiz_id')
                        ->get();


                    $totalScore = 0;
                    foreach ($quiz_results as $qui)
                    {
                        $totalScore = $totalScore + $qui->percent;
                    }

                    $resultCount = count($quiz_results);

                    if($resultCount == 0)
                    {
                        $array['aggregate_score'] = 'Nil';
                    } else {
                        $array['aggregate_score'] = $totalScore / $resultCount;
                    }

                array_push($courseStaffs, $array);
            }

            $resultArray1 = array();
            $resultArray2 = array();
            $resultArray3 = array();
            $resultArray4 = array();

            if(count($_GET) > 0)
            {

                if(isset($_GET['com_co']) && !empty($_GET['com_co']))
                {
                    $resultArray1 = $this->searchCompletedCoursesArray($courseStaffs, $_GET['com_co']);
//                    dd($resultArray1);
                }

                if(isset($_GET['inc_co']) && !empty($_GET['inc_co']))
                {
                    $resultArray2 = $this->searchInCompletedArray($courseStaffs, $_GET['inc_co']);
//                    dd($resultArray2);
                }

                if(isset($_GET['score']) && !empty($_GET['score']))
                {
                    $resultArray3 = $this->searchAvgScoreArray($courseStaffs, $_GET['score']);
                }

                if(isset($_GET['cass_id']) && !empty($_GET['cass_id']))
                {
                    $resultArray4 = $this->searchCourseAssignedArray($courseStaffs, $_GET['cass_id']);
                }

                $mergedArray = array_merge($resultArray1, $resultArray2, $resultArray3, $resultArray4);

                foreach ($mergedArray as $current_key => $current_array) {
                    $search_key = array_search($current_array, $mergedArray);
                    if ($current_key != $search_key) {
                        unset($mergedArray[$current_key]);
                    }
                }

                $this->data['courseStaffs'] = $mergedArray;

            } else {

                $this->data['courseStaffs'] = $courseStaffs;

            }


            return view('hr.report.hr_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    function searchCompletedCoursesArray($multiArray, $search_val) {
        $resultArray = array();
        for($i=0;$i<count($multiArray);$i++)
        {
            $item = $multiArray[$i];

            if($search_val == 0){
                if($item['completed_courses'] == 0){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 1){
                if($item['completed_courses'] >= 1 && $item['completed_courses'] <= 5){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 2){
                if($item['completed_courses'] >= 6 && $item['completed_courses'] <= 10){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 3){
                if($item['completed_courses'] >= 11 && $item['completed_courses'] <= 15){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 4){
                if($item['completed_courses'] >= 16 && $item['completed_courses'] <= 20){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 5){
                if($item['completed_courses'] >= 21){
                    array_push($resultArray, $item);
                }
            }

        }

        return $resultArray;
    }

    function searchInCompletedArray($multiArray, $search_val) {
        $resultArray = array();
        for($i=0;$i<count($multiArray);$i++)
        {
            $item = $multiArray[$i];

            if($search_val == 1){
                if($item['incomplete_courses'] <= 5){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 2){
                if($item['incomplete_courses'] >= 6 && $item['incomplete_courses'] <= 15){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 3){
                if($item['incomplete_courses'] >= 16){
                    array_push($resultArray, $item);
                }
            }

        }

        return $resultArray;
    }

    function searchAvgScoreArray($multiArray, $search_val) {
        $resultArray = array();
        for($i=0;$i<count($multiArray);$i++)
        {
            $item = $multiArray[$i];

            if($search_val == 0){
                if($item['aggregate_score'] == 0){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 1){
                if($item['aggregate_score'] >= 1 && $item['aggregate_score'] <= 49){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 2){
                if($item['aggregate_score'] >= 50 && $item['aggregate_score'] <= 59){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 3){
                if($item['aggregate_score'] >= 60 && $item['aggregate_score'] <= 69){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 4){
                if($item['aggregate_score'] >= 70 && $item['aggregate_score'] <= 79){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 5){
                if($item['aggregate_score'] >= 80 && $item['aggregate_score'] <= 100){
                    array_push($resultArray, $item);
                }
            }
        }

        return $resultArray;
    }

    function searchCourseAssignedArray($multiArray, $search_val) {
        $resultArray = array();
        for($i=0;$i<count($multiArray);$i++)
        {
            $item = $multiArray[$i];

            if($search_val == 0){
                if($item['courses_assigned'] == 0){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 1){
                if($item['courses_assigned'] >= 1 && $item['courses_assigned'] <= 5){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 2){
                if($item['courses_assigned'] >= 6 && $item['courses_assigned'] <= 10){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 3){
                if($item['courses_assigned'] >= 11 && $item['courses_assigned'] <= 15){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 4){
                if($item['courses_assigned'] >= 16 && $item['courses_assigned'] <= 20){
                    array_push($resultArray, $item);
                }
            }

            if($search_val == 5){
                if($item['courses_assigned'] >= 21){
                    array_push($resultArray, $item);
                }
            }
        }

        return $resultArray;
    }



    function getReportData($company){

        $staff_role_id = Role::getId('staff');

        $this->data['completed_courses'] = Course_user::where('company_id',$company->id)
            ->with('course')
            ->where('status_id',Status::getId('complete'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('company_id',$company->id)
            ->with('course')
            ->where('status_id',Status::getId('incomplete'))
            ->count();


        //get total quiz questions
        $quiz_questions = Quiz_result::where('company_id',$company->id)
            ->whereNotNull('quiz_id')
            ->groupBy(['quiz_id','user_id'])
            ->orderBy('id','desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if(is_object($quiz_questions)){
            foreach ($quiz_questions as $qq){
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        //get most active day
        $currentDateTime = Carbon::now();
        $newDateTime = Carbon::now()->subDays(7);
        $monthAgo = Carbon::now()->subDays(30);

        $endDate = $currentDateTime->format('Y-m-d');
        $startDate = $newDateTime->format('Y-m-d');
        $monthAgoDate = $monthAgo->format('Y-m-d');

        $active_log = DB::table('time_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('company_id',$company->id)
            ->whereBetween('created_at',[$startDate, $endDate])
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent','desc')
            ->first();

        $this->data['most_active'] = $active_log;


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('company_id', $company->id)
            ->where('created_at', '>',$startDate)
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
//            ->where('user_id','=', Auth::id())
            ->where('company_id','=', $company->id)
            ->where('assigned_date','>',$monthAgoDate)
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if(is_object($procrastination))
        {
            foreach($procrastination as $item){
                $sumProcrastination += $item->days;
            }
        }

        if($sumProcrastination == 0){
            $this->data['avg_procrastination'] = 0;
        } else {
            if($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }


        //get device
        //get total number of device log for company
        $device_total = Device::where('company_id',$company->id)->count();
        $mobile_device_total = Device::where('company_id',$company->id)
            ->where('type',1)
            ->count();
        $desktop_device_total = Device::where('company_id',$company->id)
            ->where('type',2)
            ->count();

        if($device_total == 0)
        {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;

        } else {
//            $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
//            $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100)/$device_total,2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100)/$device_total,2);


        }


        //get staff count and active staff count
        $this->data['staff_count'] = User::where('company_id',$company->id)
            ->where('role_id',$staff_role_id)
            ->count();

        //get most active day
        $monthsAgo = Carbon::now()->subDays(90);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('company_id',$company->id)
            ->where('completed_date','>=',$date)
            ->whereNotNull('status_id')
            ->count();
    }

    function getFiteredReportData($getData, $company){
        $user_id = Auth::id();

        $staff_role_id = Role::getId('staff');

        $fromDate = $getData['fromDate'];
        $toDate = $getData['toDate'];
        $department_id = isset($getData['did']) ? $getData['did'] : '';
        $course_id = $getData['cid'];

        $this->data['completed_courses'] = Course_user::where('company_id',$company->id)
            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->with('course')
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->where('status_id',Status::getId('complete'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('company_id',$company->id)
            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->with('course')
            ->where('course_id',$course_id)
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->where('status_id',Status::getId('incomplete'))
            ->count();


        //get total quiz questions
        $quiz_questions = Quiz_result::where('company_id',$company->id)
            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->whereNotNull('quiz_id')
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->groupBy(['quiz_id','user_id'])
            ->orderBy('id','desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if(is_object($quiz_questions)){
            foreach ($quiz_questions as $qq){
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        $active_log = DB::table('time_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('company_id',$company->id)
//            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent','desc')
            ->first();

        $this->data['most_active'] = $active_log;


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('company_id',$company->id)
//            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('company_id','=', $company->id)
            ->where('course_id',$course_id)
            ->where('department_id',$department_id)
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if(is_object($procrastination))
        {
            foreach($procrastination as $item){
                $sumProcrastination += $item->days;
            }
        }

        if($sumProcrastination == 0){
            $this->data['avg_procrastination'] = 0;
        } else {
            if($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }


        //get total number of device log for company
        $device_total = Device::where('company_id',$company->id)
                ->where('department_id',$department_id)
                ->count();
        $mobile_device_total = Device::where('company_id',$company->id)
            ->where('department_id',$department_id)
            ->where('type',1)
            ->count();
        $desktop_device_total = Device::where('company_id',$company->id)
            ->where('type',2)
            ->count();

        if($device_total == 0)
        {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;

        } else {
//            $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
//            $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100)/$device_total,2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100)/$device_total,2);


        }


        //get staff count and active staff count
        $this->data['staff_count'] = User::where('company_id',$company->id)
            ->where('department_id',$department_id)
            ->where('role_id',$staff_role_id)
            ->count();

        //get most active day
        $monthsAgo = Carbon::now()->subDays(90);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('company_id',$company->id)
            ->where('department_id',$department_id)
            ->where('completed_date','>=',$date)
            ->whereNotNull('status_id')
            ->count();

    }

    public function staff(Request $request, $domain, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            $this->data['courses'] = Course_user::where('user_id',$user_id)
                ->where('company_id', $company->id)
                ->has('course')
                ->with('course')
                ->get();

            $quiz_results = Quiz_result::where('company_id', $company->id)
                ->has('company')
                ->has('quiz')
                ->has('course')
                ->has('user')
                ->orderBy('percent','desc')
                ->groupBy('quiz_id')
                ->get();

            //get all courses assigned to staff
            $course_users = Course_user::where('user_id',$user_id)
                ->where('company_id', $company->id)
                ->has('course')
                ->has('status')
                ->with('course')
                ->get();
//
            $courseSummary = array();
            for($i=0; $i<count($quiz_results); $i++)
            {
                $item = $quiz_results[$i];
                $array['i'] = $i+1;
                $array['course_name'] = $item->course->name;
                $array['quiz_name'] = $item->quiz->name;
                $array['score'] = $item->percent;

                $course_user = Course_user::where('user_id',$user_id)
                    ->where('company_id', $company->id)
                    ->where('course_id', $item->course->id)
                    ->has('status')
                    ->first();
                if(is_object($course_user))
                {
                    $array['status'] = $course_user->status->name;
                } else {
                    $array['status'] = '';
                }

                //get grade status
                if($item->course->passmark > $item->percent){
                    $array['grade'] = 'Failed';
                } else {
                    $array['grade'] = 'Pass';
                }

                array_push($courseSummary, $array);

            }

            $this->data['summary'] = $courseSummary;
                //get all quiz attached

            if(isset($_GET['fromDate']) && isset($_GET['endDate'])) {

                $this->getStaffFiteredReportData($_GET, $user_id);
            } else {
                $this->getStaffReportData($user_id);
            }


            return view('hr.report.hr_report_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupReport(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            $this->data['staff'] = Group_staff::where('group_id', $group_id)
                ->with('user')
                ->has('user')
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['course'] = Course_group::where('group_id', $group_id)
                ->with('course')
                ->has('course')
                ->orderBy('id','desc')
                ->get();

            return view('hr.report.hr_group_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function courseReport(Request $request, $domain, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Report';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            if(!is_object($course)){
                return redirect('hr/courses')->with('error','Course does not exist!');
            }

            $this->data['modules'] = $course->modules;

            $this->data['course_report_page'] = 'yes';

            if(isset($_GET['fromDate']) && isset($_GET['toDate'])) {

                $this->getCourseFiteredReportData($_GET, $course);
            } else {
                $this->getCourseReportData($course);
            }

//            $this->data['nocourse'] = 'yes';


            return view('hr.course.hr_course_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    function getCourseReportData($course){

        $currentDateTime = Carbon::now();
        $newDateTime = Carbon::now()->subDays(7);
        $monthAgo = Carbon::now()->subDays(30);

        $endDate = $currentDateTime->format('Y-m-d');
        $startDate = $newDateTime->format('Y-m-d');
        $monthAgoDate = $monthAgo->format('Y-m-d');


        $this->data['completed_courses'] = Course_user::where('course_id',$course->id)
            ->with('course')
            ->where('status_id',Status::getId('complete'))
            ->count();




        $this->data['incomplete_courses'] = Course_user::where('course_id',$course->id)
            ->with('course')
            ->where('status_id',Status::getId('incomplete'))
            ->count();



        //get total quiz questions
        $quiz_questions = Quiz_result::where('course_id',$course->id)
            ->whereNotNull('quiz_id')
            ->groupBy(['quiz_id','user_id'])
            ->orderBy('id','desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if(is_object($quiz_questions)){
            foreach ($quiz_questions as $qq){
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        //get most active day

        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id',$course->id)
            ->where('created_at','>', $monthAgoDate )
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent','desc')
            ->first();


        if(is_object($active_log))
        {
            $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
        } else {
            $this->data['most_active_day'] = "Nil";
        }


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id', $course->id)
            ->where('created_at', '>',$startDate)
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('course_id','=', $course->id)
            ->where('assigned_date','>',$monthAgoDate)
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if(is_object($procrastination))
        {
            foreach($procrastination as $item){
                $sumProcrastination += $item->days;
            }
        }

        if($sumProcrastination == 0){
            $this->data['avg_procrastination'] = 0;
        } else {
            if($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }


        //course rating
        $course_rating = Course_rating::where('course_id',$course->id)
            ->where('created_at','>', $monthAgoDate)
            ->avg('rate');

        if(is_object($course_rating))
        {
            $this->data['course_rating'] = $course_rating;
        } else {
            $this->data['course_rating'] = 'Nil';
        }



        //get device
        //get total number of device log for company
        $device_total = Device::where('course_id',$course->id)->count();
        $mobile_device_total = Device::where('course_id',$course->id)
            ->where('type',1)
            ->count();
        $desktop_device_total = Device::where('course_id',$course->id)
            ->where('type',2)
            ->count();

        if($device_total == 0)
        {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;

        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100)/$device_total,2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100)/$device_total,2);
        }

        //get most active day
        $monthsAgo = Carbon::now()->subDays(90);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('course_id',$course->id)
            ->where('completed_date','>=',$date)
            ->whereNotNull('status_id')
            ->count();
    }

    function getCourseFiteredReportData($getData, $course){

        $fromDate = $getData['fromDate'];
        $toDate = $getData['toDate'];

        $this->data['completed_courses'] = Course_user::where('course_id',$course->id)
            ->with('course')
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->where('status_id',Status::getId('complete'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('course_id',$course->id)
            ->with('course')
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->where('status_id',Status::getId('incomplete'))
            ->count();


        //get total quiz questions
        $quiz_questions = Quiz_result::where('course_id',$course->id)
            ->whereNotNull('quiz_id')
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->groupBy(['quiz_id','user_id'])
            ->orderBy('id','desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if(is_object($quiz_questions)){
            foreach ($quiz_questions as $qq){
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;

        //get most active day
        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id',$course->id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent','desc')
            ->first();


        if(is_object($active_log))
        {
            $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
        } else {
            $this->data['most_active_day'] = "Nil";
        }


        $course_rating = Course_rating::where('course_id',$course->id)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->avg('rate');

        if(is_object($course_rating))
        {
            $this->data['course_rating'] = $course_rating;
        } else {
            $this->data['course_rating'] = 'Nil';
        }


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id',$course->id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60 * 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('course_id',$course->id)
            ->whereBetween('assigned_date',[$fromDate, $toDate])
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if(is_object($procrastination))
        {
            foreach($procrastination as $item){
                $sumProcrastination += $item->days;
            }
        }

        if($sumProcrastination == 0){
            $this->data['avg_procrastination'] = 0;
        } else {
            if($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }


        //get total number of device log for company
        $device_total = Device::where('course_id',$course->id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->count();
        $mobile_device_total = Device::where('course_id',$course->id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->where('type',1)
            ->count();
        $desktop_device_total = Device::where('course_id',$course->id)
            ->whereBetween('created_at',[$fromDate, $toDate])
            ->where('type',2)
            ->count();

        if($device_total == 0)
        {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;

        } else {
//            $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
//            $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100)/$device_total,2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100)/$device_total,2);


        }


        //get most active day
//        $monthsAgo = Carbon::now()->subDays(30);
//        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('course_id',$course->id)
//            ->where('completed_date','>=',$date)
            ->whereBetween('completed_date',[$fromDate, $toDate])
            ->whereNotNull('status_id')
            ->count();

    }


    function getStaffReportData($user_id)
    {

        $currentDateTime = Carbon::now();
        $newDateTime = Carbon::now()->subDays(7);
        $monthAgo = Carbon::now()->subDays(30);

        $endDate = $currentDateTime->format('Y-m-d');
        $startDate = $newDateTime->format('Y-m-d');
        $monthAgoDate = $monthAgo->format('Y-m-d');


        $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
            ->with('course')
            ->where('status_id',Status::getId('complete'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
            ->with('course')
            ->where('status_id',Status::getId('incomplete'))
            ->count();



        //get total quiz questions
        $quiz_questions = Quiz_result::where('user_id',$user_id)
            ->whereNotNull('quiz_id')
            ->groupBy(['quiz_id','user_id'])
            ->orderBy('id','desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if(is_object($quiz_questions)){
            foreach ($quiz_questions as $qq){
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        //get most active day
        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('user_id',$user_id)
            ->where('created_at','>', $monthAgoDate )
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent','desc')
            ->first();


        if(is_object($active_log))
        {
            $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
        } else {
            $this->data['most_active_day'] = "Nil";
        }


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('user_id', $user_id)
            ->where('created_at', '>',$startDate)
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('user_id','=', $user_id)
            ->where('assigned_date','>',$monthAgoDate)
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if(is_object($procrastination))
        {
            foreach($procrastination as $item){
                $sumProcrastination += $item->days;
            }
        }

        if($sumProcrastination == 0){
            $this->data['avg_procrastination'] = 0;
        } else {
            if($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }
    }

    function getStaffFiteredReportData($getData, $user_id)
    {

        $fromDate = $getData['fromDate'];
        $toDate = $getData['endDate'];

        if(isset($getData['cid'])){

            $course_id = $getData['cid'];

            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->where('course_id',$course_id)
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('complete'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->where('course_id',$course_id)
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('incomplete'))
                ->count();


            //get total quiz questions
            $quiz_questions = Quiz_result::where('user_id',$user_id)
                ->where('course_id',$course_id)
                ->whereNotNull('quiz_id')
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->groupBy(['quiz_id','user_id'])
                ->orderBy('id','desc')
                ->get();

            $totalQuizQuestion = 0;
            $totalCorrectQuizQuestion = 0;
            $totalWrongQuizQuestion = 0;
            if(is_object($quiz_questions)){
                foreach ($quiz_questions as $qq){
                    $totalQuizQuestion += $qq->total;
                    $totalCorrectQuizQuestion += $qq->correct;
                    $totalWrongQuizQuestion += $qq->wrong;
                }
            }

            $this->data['totalQuizQuestion'] = $totalQuizQuestion;
            $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
            $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;

            //get most active day
            $active_log = DB::table('course_tracker')
                ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                ->where('user_id',$user_id)
                ->where('course_id',$course_id)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->groupByRaw(DB::raw("DAY(`created_at`)"))
                ->orderBy('user_timespent','desc')
                ->first();


            if(is_object($active_log))
            {
                $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
            } else {
                $this->data['most_active_day'] = "Nil";
            }



            //hours spent on learning in the past one week
            $learning_hours = DB::table('course_tracker')
                ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                ->where('user_id',$user_id)
                ->where('course_id',$course_id)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->first();

            $this->data['learning_hours'] = $learning_hours->user_timespent / 60 * 60;
            $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

            //get average procrastination
            $procrastination = DB::table('course_user')
                ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                ->where('user_id',$user_id)
                ->where('course_id',$course_id)
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->whereNotNull('assigned_date')
                ->whereNotNull('start_date')
                ->groupBy('course_id')
                ->get();

            $total = count($procrastination);
            $sumProcrastination = 0;
            if(is_object($procrastination))
            {
                foreach($procrastination as $item){
                    $sumProcrastination += $item->days;
                }
            }

            if($sumProcrastination == 0){
                $this->data['avg_procrastination'] = 0;
            } else {
                if($total == 0)
                    $total = 1;

                $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
            }
        } else {



            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('complete'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('incomplete'))
                ->count();


            //get total quiz questions
            $quiz_questions = Quiz_result::where('user_id',$user_id)
                ->whereNotNull('quiz_id')
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->groupBy(['quiz_id','user_id'])
                ->orderBy('id','desc')
                ->get();

            $totalQuizQuestion = 0;
            $totalCorrectQuizQuestion = 0;
            $totalWrongQuizQuestion = 0;
            if(is_object($quiz_questions)){
                foreach ($quiz_questions as $qq){
                    $totalQuizQuestion += $qq->total;
                    $totalCorrectQuizQuestion += $qq->correct;
                    $totalWrongQuizQuestion += $qq->wrong;
                }
            }

            $this->data['totalQuizQuestion'] = $totalQuizQuestion;
            $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
            $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;

            //get most active day
            $active_log = DB::table('course_tracker')
                ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                ->where('user_id',$user_id)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->groupByRaw(DB::raw("DAY(`created_at`)"))
                ->orderBy('user_timespent','desc')
                ->first();


            if(is_object($active_log))
            {
                $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
            } else {
                $this->data['most_active_day'] = "Nil";
            }



            //hours spent on learning in the past one week
            $learning_hours = DB::table('course_tracker')
                ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                ->where('user_id',$user_id)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->first();

            $this->data['learning_hours'] = $learning_hours->user_timespent / 60 * 60;
            $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

            //get average procrastination
            $procrastination = DB::table('course_user')
                ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                ->where('user_id',$user_id)
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->whereNotNull('assigned_date')
                ->whereNotNull('start_date')
                ->groupBy('course_id')
                ->get();

            $total = count($procrastination);
            $sumProcrastination = 0;
            if(is_object($procrastination))
            {
                foreach($procrastination as $item){
                    $sumProcrastination += $item->days;
                }
            }

            if($sumProcrastination == 0){
                $this->data['avg_procrastination'] = 0;
            } else {
                if($total == 0)
                    $total = 1;

                $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
            }


        }


    }

    public function leaderboard(Request $request, $domain)
    {
        try
        {
            $this->data['company'] = $company = $request->tenant;
            $company_id = $company->id;
            $this->data['title'] = 'Manage Leaderboard';
            $this->data['company_id'] = $company_id;

            $this->data['board'] = Quiz_result::where('company_id', $company_id)
                ->has('company')
                ->orderBy('percent','desc')
                ->has('quiz')
                ->has('user')
                ->get();

            return view('hr.report.leaderboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

}
