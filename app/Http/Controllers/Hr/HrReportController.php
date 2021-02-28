<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Device;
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

            $this->data['report_staff_page'] = 'yes';

            $this->data['subscription'] = $company->currentSubscription();

            if(is_object($this->data['subscription'])){
                $this->data['plan'] = $this->data['subscription']->plan;
            } else {
                $this->data['plan'] = null;
            }

            //get all company courses
            $this->data['company_courses'] = Course_company::where('company_id',$company->id)->with('course')->has('course')->get();
            $this->data['departments'] = Department::where('company_id',$company->id)->get();

            $staff_role_id = Role::getId('staff');
            $hr_role_id = Role::getId('hr');
            $active_id = Status::getId('active');
            $inactive_id = Status::getId('inactive');




            $this->data['davton_course_count'] = Course_company::where('company_id',$company->id)
                ->whereNotNull('license_count')
                ->count();

            $this->data['custom_course_count'] = Course::where('company_id',$company->id)
                ->count();


            $this->data['title'] = 'Manage Company Reports';

            $this->data['reportpage'] = 'yes';




            if(isset($_GET['fromDate']) && isset($_GET['toDate'])) {

                $this->getFiteredReportData($_GET, $company);
            } else {
                $this->getReportData($company);
            }

            return view('hr.report.hr_report_home')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    function getReportData($company){

        $staff_role_id = Role::getId('staff');
//        $user_id = Auth::id();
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
            $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
            $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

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
        $department_id = $getData['did'];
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
            $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
            $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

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

            return view('hr.report.hr_group_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
