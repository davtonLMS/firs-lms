<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyActivityLog;
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_group;
use App\Models\Course_rating;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Device;
use App\Models\Emailcontent;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Mail;
use App\Models\Quiz_result;
use App\Models\Role;
use App\Models\Status;
use App\Models\SurveyResponse;
use App\Models\Topic;
use App\Models\Transaction;
use App\Models\User_company;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReportController extends Controller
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
            $this->data['title'] = 'Manage Reports';

            $this->data['reportpage'] = 'yes';

            if (isset($_GET['fromDate']) && isset($_GET['toDate'])) {

                $this->getFilteredReport($_GET);
            } else {
                $this->getReport();
            }

            return view('company_admin.report.report')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function SurveyResponse()
    {
        try {
            $this->data['title'] = 'Survey Response';

            $this->data['company_page'] = 'yes';
            $this->data['pagename'] = 'Survey Response';


            if (count($_GET) > 0) {
                // dd($this->data['survey']);
                if (isset($_GET['comp']) && !empty($_GET['comp'])) {

                    $this->data['courses'] = Course::orderBy('id', 'desc')
                        ->with('category')
                        ->where('company_id', $_GET['comp'])
                        ->with('type')
                        ->get();

                    $this->data['survey'] = SurveyResponse::orderBy('id', 'desc')
                        ->with(['course_user.company', 'course_user.course', 'user'])
                        ->whereHas('course_user.company', function ($query) {
                            $query->where('id', $_GET['comp']);
                        })
                        ->paginate($this->page_count);
                }

                if (isset($_GET['cou']) && !empty($_GET['cou'])) {
                    $this->data['survey'] = SurveyResponse::orderBy('id', 'desc')
                        ->with(['course_user.company', 'course_user.course', 'user'])
                        ->whereHas('course_user.course', function ($query) {
                            $query->where('name', $_GET['cou']);
                        })
                        ->paginate($this->page_count);

                    $this->data['courses'] = Course::orderBy('id', 'desc')
                        ->with('category')
                        ->with('type')
                        ->get();
                }

                // if (isset($_GET['sd']) && isset($_GET['ed'])) {
                //     $fromDate = $_GET['sd'];
                //     $toDate = $_GET['ed'];

                //     $this->data['survey'] = SurveyResponse::orderBy('id', 'desc')->whereBetween('created_at', [$fromDate, $toDate])->with('course_user.course', 'course_user.company', 'user')->paginate($this->page_count);

                //     $this->data['courses'] = Course::orderBy('id', 'desc')
                //         ->with('category')
                //         ->with('type')
                //         ->get();
                // }

                if (!empty($_GET['sd']) && !empty($_GET['ed'])) {
                    $fromDate = $_GET['sd'];
                    $toDate = $_GET['ed'];
                    dd("issdfghjkl");

                    $this->data['survey'] = SurveyResponse::orderBy('id', 'desc')->whereBetween('created_at', [$fromDate, $toDate])->with('course_user.course', 'course_user.company', 'user')->paginate($this->page_count);

                    $this->data['courses'] = Course::orderBy('id', 'desc')
                        ->with('category')
                        ->with('type')
                        ->get();
                }
            } else {
                $this->data['survey'] = SurveyResponse::orderBy('id', 'desc')->with('course_user.course', 'course_user.company', 'user')->paginate($this->page_count);


                // dd($this->data['survey']);
                $this->data['courses'] = Course::orderBy('id', 'desc')
                    ->with('category')
                    ->with('type')
                    ->get();
            }
            $this->data['all_companies'] = Company::all();
            return view('company_admin.report.surveyresponse')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    protected function getReport()
    {
        $carbon = Carbon::now();
        $year = $carbon->year;
        $month = $carbon->month;
        $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();

        $firstDay = Carbon::createFromDate($year, $month, 1);
        $lastDay = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $this->data['course_count'] = Course::whereIn('company_id',$companyArray)->whereBetween('created_at', [$firstDay, $lastDay])
            ->count();
        $this->data['course_count_all'] = Course::whereIn('company_id',$companyArray)->count();
        $staff_id = Role::getId('staff');
        $active_id = Status::getId('active', 'account');
        $success_status_id = Status::getId('success', 'txn');
        $this->data['staff_count'] = User::whereIn('company_id',$companyArray)->where('role_id', $staff_id)->count();
        $this->data['male_count'] = User::whereIn('company_id',$companyArray)->where('gender_id', 2)->count();
        $this->data['female_count'] = User::whereIn('company_id',$companyArray)->where('gender_id', 1)->count();
        $this->data['companies_count'] = Company::whereIn('company_id',$companyArray)->count();
        // $this->data['active_companies_count'] = Company::where('status_id', $active_id)->count();
        $this->data['active_companies_count'] = CompanyActivityLog::whereIn('company_id',$companyArray)->whereBetween('created_at', [$firstDay, $lastDay])
            ->distinct('company_id')
            ->count('company_id');

        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->whereIn('company_id',$companyArray)
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'], 2, '.', ',');






//        $this->data['course_revenue'] = Transaction::where('status_id', $success_status_id)
//            ->has('course')
//            ->sum('amount');
//
//        $this->data['subscription_revenue'] = Transaction::where('status_id', $success_status_id)
//            ->has('subscription')
//            ->sum('amount');


        $monthsAgo = Carbon::now()->subDays(90);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::whereIn('company_id',$companyArray)->where('completed_date', '>=', $date)
            ->whereNotNull('status_id')
            ->count();


        //get total number of device log for company
        $device_total = Device::whereIn('company_id',$companyArray)->count();
        $mobile_device_total = Device::whereIn('company_id',$companyArray)->where('type', 1)->count();
        $desktop_device_total = Device::whereIn('company_id',$companyArray)->where('type', 2)->count();

        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }


        //get overall completion rate and average score
        $this->data['completion_rate'] = round(Course_user::whereIn('company_id',$companyArray)->whereBetween('created_at', [$firstDay, $lastDay])
            ->selectRaw('
             (SUM(CASE WHEN status_id = ? THEN 1 ELSE 0 END) / COUNT(*)) * 100 as completion_rate
         ', [Status::getId('completed')])->value('completion_rate'), 2);


        $this->data['average_score'] = round(Course_user::whereIn('company_id',$companyArray)->whereBetween('created_at', [$firstDay, $lastDay])->avg('score'), 2);
    }

    protected function getFilteredReport($getData)
    {

        $fromDate = $getData['fromDate'];
        $toDate = $getData['toDate'];
        $staff_id = Role::getId('staff');
        $active_id = Status::getId('active', 'account');
        $success_status_id = Status::getId('success', 'txn');
        $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();



        $this->data['course_count'] = Course::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])
            ->count();
        $this->data['course_count_all'] = Course::whereIn('company_id',$companyArray)->count();
        $this->data['staff_count'] = User::whereIn('company_id',$companyArray)->where('role_id', $staff_id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();

        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->whereIn('company_id',$companyArray)
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'], 2, '.', ',');




        $this->data['male_count'] = User::whereIn('company_id',$companyArray)->where('gender_id', 2)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();
        $this->data['female_count'] = User::whereIn('company_id',$companyArray)->where('gender_id', 1)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();


        $this->data['companies_count'] = Company::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])
            ->count();
        // $this->data['active_companies_count'] = Company::where('status_id', $active_id)
        //     ->whereBetween('created_at', [$fromDate, $toDate])
        //     ->count();
        $this->data['active_companies_count'] = CompanyActivityLog::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])
            ->distinct('company_id')
            ->count('company_id');

//        $this->data['course_revenue'] = Transaction::where('status_id', $success_status_id)
//            ->whereBetween('created_at', [$fromDate, $toDate])
//            ->has('course')
//            ->sum('amount');
//
//        $this->data['subscription_revenue'] = Transaction::where('status_id', $success_status_id)
//            ->whereBetween('created_at', [$fromDate, $toDate])
//            ->has('subscription')
//            ->sum('amount');


        $monthsAgo = Carbon::now()->subDays(90);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::whereIn('company_id',$companyArray)->whereBetween('completed_date', [$fromDate, $toDate])
            ->whereNotNull('status_id')
            ->count();


        //get total number of device log for company
        $device_total = Device::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])->count();
        $mobile_device_total = Device::whereIn('company_id',$companyArray)->where('type', 1)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();
        $desktop_device_total = Device::whereIn('company_id',$companyArray)->where('type', 2)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();

        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }

        //get overall completion rate and average score
        $this->data['completion_rate'] = round(Course_user::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])
            ->selectRaw('
                (SUM(CASE WHEN status_id = ? THEN 1 ELSE 0 END) / COUNT(*)) * 100 as completion_rate
            ', [Status::getId('completed')])->value('completion_rate'), 2);


        $this->data['average_score'] = round(Course_user::whereIn('company_id',$companyArray)->whereBetween('created_at', [$fromDate, $toDate])->avg('score'), 2);
    }

    public function course(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Report';

            $this->data['reportpage'] = 'yes';

            $course = Course::find($course_id);

            if (!is_object($course)) {
                return back()->with('error', 'course does not exist');
            }

            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $this->getFilteredCourseReport($_GET, $course);
            } else {
                $this->getCourseReport($course);
            }

            return view('company_admin.course.course_report')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    protected function getCourseReport($course)
    {

        $monthAgoDate = Carbon::now()->subDays(30)->format('Y-m-d');

        $this->data['completed_courses'] = Course_user::where('course_id', $course->id)
            ->with('course')
            ->where('status_id', Status::getId('completed'))
            ->count();

        $this->data['incomplete_courses'] = Course_user::where('company_id', $course->id)
            ->with('course')
            ->where('status_id', Status::getId('uncompleted'))
            ->count();

        //get most active day
        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id', $course->id)
            ->where('created_at', '>', $monthAgoDate)
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent', 'desc')
            ->first();


        if (is_object($active_log)) {
            $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
        } else {
            $this->data['most_active_day'] = "Nil";
        }


        //get total quiz questions
        $quiz_questions = Quiz_result::where('course_id', $course->id)
            ->whereNotNull('quiz_id')
            ->groupBy(['quiz_id', 'user_id'])
            ->orderBy('id', 'desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if (is_object($quiz_questions)) {
            foreach ($quiz_questions as $qq) {
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id', $course->id)
            ->where('created_at', '>', $monthAgoDate)
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'], 2, '.', ',');


        //course rating
        $course_rating = Course_rating::where('course_id', $course->id)
            ->where('created_at', '>', $monthAgoDate)
            ->avg('rate');

        if (is_object($course_rating)) {
            $this->data['course_rating'] = $course_rating;
        } else {
            $this->data['course_rating'] = 'Nil';
        }


        //get total number of device log for company
        $device_total = Device::where('company_id', $course->id)->count();
        $mobile_device_total = Device::where('company_id', $course->id)
            ->where('type', 1)
            ->count();
        $desktop_device_total = Device::where('company_id', $course->id)
            ->where('type', 2)
            ->count();

        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }


        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            //            ->where('user_id','=', Auth::id())
            ->where('course_id', '=', $course->id)
            ->where('assigned_date', '>', $monthAgoDate)
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if (is_object($procrastination)) {
            foreach ($procrastination as $item) {
                $sumProcrastination += $item->days;
            }
        }

        if ($sumProcrastination == 0) {
            $this->data['avg_procrastination'] = 0;
        } else {
            if ($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }


        //get most active day
        $monthsAgo = Carbon::now()->subDays(30);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('course_id', $course->id)
            ->where('completed_date', '>=', $date)
            ->whereNotNull('status_id')
            ->count();
    }
    protected function getFilteredCourseReport($getData, $course)
    {

        $fromDate = $getData['sd'];
        $toDate = $getData['ed'];

        $this->data['completed_courses'] = Course_user::where('course_id', $course->id)
            ->with('course')
            ->whereBetween('assigned_date', [$fromDate, $toDate])
            ->where('status_id', Status::getId('completed'))
            ->count();

        $this->data['incomplete_courses'] = Course_user::where('company_id', $course->id)
            ->with('course')
            ->whereBetween('assigned_date', [$fromDate, $toDate])
            ->where('status_id', Status::getId('uncompleted'))
            ->count();

        //get most active day
        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id', $course->id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupByRaw(DB::raw("DAY(`created_at`)"))
            ->orderBy('user_timespent', 'desc')
            ->first();


        if (is_object($active_log)) {
            $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
        } else {
            $this->data['most_active_day'] = "Nil";
        }

        //get total quiz questions
        $quiz_questions = Quiz_result::where('course_id', $course->id)
            ->whereNotNull('quiz_id')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->groupBy(['quiz_id', 'user_id'])
            ->orderBy('id', 'desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if (is_object($quiz_questions)) {
            foreach ($quiz_questions as $qq) {
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        //hours spent on learning in the past one week
        $learning_hours = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
            ->where('course_id', $course->id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'], 2, '.', ',');

        //course rating
        $course_rating = Course_rating::where('course_id', $course->id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->avg('rate');

        if (is_object($course_rating)) {
            $this->data['course_rating'] = $course_rating;
        } else {
            $this->data['course_rating'] = 'Nil';
        }


        //get total number of device log for company
        $device_total = Device::where('company_id', $course->id)->count();
        $mobile_device_total = Device::where('company_id', $course->id)
            ->where('type', 1)
            ->count();
        $desktop_device_total = Device::where('company_id', $course->id)
            ->where('type', 2)
            ->count();

        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }


        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('course_id', '=', $course->id)
            ->whereBetween('assigned_date', [$fromDate, $toDate])
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if (is_object($procrastination)) {
            foreach ($procrastination as $item) {
                $sumProcrastination += $item->days;
            }
        }

        if ($sumProcrastination == 0) {
            $this->data['avg_procrastination'] = 0;
        } else {
            if ($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
        }

        //get most active day
        $this->data['active_staff_count'] = Course_user::where('course_id', $course->id)
            ->whereBetween('completed_date', [$fromDate, $toDate])
            ->whereNotNull('status_id')
            ->count();
    }

    public function company(Request $request, $company_id)
    {
        try {

            $company_id = (int) $company_id;
            $this->data['company'] = $company = Company::find($company_id);

            if (!is_object($company)) {
                return back()->with('error', 'page does not exist');
            }


            $this->data['title'] = 'Manage Company Reports';

            $this->data['reportpage'] = 'yes';

            $this->data['courses'] = Course_company::where('company_id', $company->id)
                ->has('course')
                ->with('course')
                ->get();

            $this->data['subscription'] = $company->currentSubscription();

            if (is_object($this->data['subscription'])) {
                $this->data['plan'] = $this->data['subscription']->plan;
            } else {
                $this->data['plan'] = null;
            }


            if (isset($_GET['sd']) && isset($_GET['ed'])) {
                $this->getFilteredCompanyReport($_GET, $company);
            } else {
                $this->getCompanyReport($company);
            }

            return view('company_admin.company.company_reports')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    protected function getCompanyReport($company)
    {

        $staff_role_id = Role::getId('staff');

        $monthAgoDate = Carbon::now()->subDays(30)->format('Y-m-d');


        $this->data['completed_courses'] = Course_user::where('company_id', $company->id)
            ->with('course')
            ->where('status_id', Status::getId('completed'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('company_id', $company->id)
            ->with('course')
            ->where('status_id', Status::getId('uncompleted'))
            ->count();

        $this->data['staff_count'] = User::where('company_id', $company->id)
            ->where('role_id', $staff_role_id)
            ->count();

        // $this->data['active_staff_count'] = User::where('company_id', $company->id)
        //     ->where('role_id', $staff_role_id)
        //     ->whereNull('status_id')
        //     ->count();




        $monthsAgo = Carbon::now()->subDays(30);
        $date = $monthsAgo->format('Y-m-d');

        $this->data['active_staff_count'] = Course_user::where('company_id', $company->id)
            ->where('completed_date', '>=', $date)
            ->whereNotNull('status_id')
            ->count();


        // Sum all time spent by users in the company in the past 7 days
        $learning_hours = DB::table('course_tracker')
            ->where('company_id', $company->id)
            ->where('created_at', '>=', $date)
            ->sum('timespent'); // in minutes

        // Convert to hours and format
        $this->data['learning_hours'] = number_format($learning_hours / 60, 2, '.', ',');

        $this->data['davton_course_count'] = Course_company::where('company_id', $company->id)
            ->whereNotNull('license_count')
            ->count();

        $this->data['custom_course_count'] = Course::where('company_id', $company->id)
            ->count();


        //get total quiz questions
        $quiz_questions = Quiz_result::where('company_id', $company->id)
            ->whereNotNull('quiz_id')
            ->groupBy(['quiz_id', 'user_id'])
            ->orderBy('id', 'desc')
            ->get();

        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if (is_object($quiz_questions)) {
            foreach ($quiz_questions as $qq) {
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;



        //get total number of device log for company
        $device_total = Device::where('company_id', $company->id)->count();
        $mobile_device_total = Device::where('company_id', $company->id)
            ->where('type', 1)
            ->count();
        $desktop_device_total = Device::where('company_id', $company->id)
            ->where('type', 2)
            ->count();

        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }


        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            //            ->where('user_id','=', Auth::id())
            ->where('company_id', '=', $company->id)
            ->where('assigned_date', '>', $monthAgoDate)
            ->whereNotNull('assigned_date')
            ->whereNotNull('start_date')
            ->groupBy('course_id')
            ->get();

        $total = count($procrastination);
        $sumProcrastination = 0;
        if (is_object($procrastination)) {
            foreach ($procrastination as $item) {
                $sumProcrastination += $item->days;
            }
        }

        if ($sumProcrastination == 0) {
            $this->data['avg_procrastination'] = 0;
        } else {
            if ($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = number_format($sumProcrastination / $total, 2);
        }
    }
    protected function getFilteredCompanyReport($getData, $company)
    {

        $staff_role_id = Role::getId('staff');

        $fromDate = $getData['sd'];
        $toDate = $getData['ed'];
        $course_id = isset($getData['cid']) ? $getData['cid'] : "";


        if (isset($getData['cid']) && $getData['cid'] != "") {
            $this->data['completed_courses'] = Course_user::where('company_id', $company->id)
                ->with('course')
                ->where('course_id', $course_id)
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->where('status_id', Status::getId('completed'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('company_id', $company->id)
                ->with('course')
                ->where('course_id', $course_id)
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->where('status_id', Status::getId('uncompleted'))
                ->count();

            //get total quiz questions
            $quiz_questions = Quiz_result::where('company_id', $company->id)
                ->whereNotNull('quiz_id')
                ->where('course_id', $course_id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->groupBy(['quiz_id', 'user_id'])
                ->orderBy('id', 'desc')
                ->get();


            //get total number of device log for company
            $device_total = Device::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count();

            $mobile_device_total = Device::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('type', 1)
                ->count();

            $desktop_device_total = Device::where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('type', 2)
                ->count();


            //get average procrastination
            $procrastination = DB::table('course_user')
                ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                ->where('company_id', '=', $company->id)
                ->where('course_id', $course_id)
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->whereNotNull('assigned_date')
                ->whereNotNull('start_date')
                ->groupBy('course_id')
                ->get();
        } else {

            $this->data['completed_courses'] = Course_user::where('company_id', $company->id)
                ->with('course')
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->where('status_id', Status::getId('completed'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('company_id', $company->id)
                ->with('course')
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->where('status_id', Status::getId('uncompleted'))
                ->count();

            //get total quiz questions
            $quiz_questions = Quiz_result::where('company_id', $company->id)
                ->whereNotNull('quiz_id')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->groupBy(['quiz_id', 'user_id'])
                ->orderBy('id', 'desc')
                ->get();


            //get total number of device log for company
            $device_total = Device::where('company_id', $company->id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count();

            $mobile_device_total = Device::where('company_id', $company->id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('type', 1)
                ->count();

            $desktop_device_total = Device::where('company_id', $company->id)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->where('type', 2)
                ->count();


            //get average procrastination
            $procrastination = DB::table('course_user')
                ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                ->where('company_id', '=', $company->id)
                ->whereBetween('assigned_date', [$fromDate, $toDate])
                ->whereNotNull('assigned_date')
                ->whereNotNull('start_date')
                ->groupBy('course_id')
                ->get();
        }


        $totalQuizQuestion = 0;
        $totalCorrectQuizQuestion = 0;
        $totalWrongQuizQuestion = 0;
        if (is_object($quiz_questions)) {
            foreach ($quiz_questions as $qq) {
                $totalQuizQuestion += $qq->total;
                $totalCorrectQuizQuestion += $qq->correct;
                $totalWrongQuizQuestion += $qq->wrong;
            }
        }

        $this->data['totalQuizQuestion'] = $totalQuizQuestion;
        $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
        $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;


        $this->data['staff_count'] = User::where('company_id', $company->id)
            ->where('role_id', $staff_role_id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();

        $this->data['active_staff_count'] = Course_user::where('company_id', $company->id)
            ->whereBetween('completed_date', [$fromDate, $toDate])
            ->whereNotNull('status_id')
            ->count();

        // $this->data['active_staff_count'] = User::where('company_id', $company->id)
        //     ->where('role_id', $staff_role_id)
        //     ->whereBetween('created_at', [$fromDate, $toDate])
        //     ->whereNull('status_id')
        //     ->count();

        // Sum all time spent by users in the company in the past 7 days
        $learning_hours = DB::table('course_tracker')
            ->where('company_id', $company->id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->sum('timespent'); // in minutes

        // Convert to hours and format
        $this->data['learning_hours'] = number_format($learning_hours / 60, 2, '.', ',');


        $this->data['davton_course_count'] = Course_company::where('company_id', $company->id)
            ->whereNotNull('license_count')
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();

        $this->data['custom_course_count'] = Course::where('company_id', $company->id)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->count();


        if ($device_total == 0) {
            $this->data['mobile_percent'] = 0;
            $this->data['desktop_percent'] = 0;
        } else {
            $this->data['mobile_percent'] = number_format(($mobile_device_total * 100) / $device_total, 2);
            $this->data['desktop_percent'] = number_format(($desktop_device_total * 100) / $device_total, 2);
        }


        $total = count($procrastination);
        $sumProcrastination = 0;
        if (is_object($procrastination)) {
            foreach ($procrastination as $item) {
                $sumProcrastination += $item->days;
            }
        }

        if ($sumProcrastination == 0) {
            $this->data['avg_procrastination'] = 0;
        } else {
            if ($total == 0)
                $total = 1;

            $this->data['avg_procrastination'] = number_format($sumProcrastination / $total, 2);
        }
    }

    public function staff(Request $request, $staff_id)
    {
        try {
            $this->data['title'] = 'View Staff Report';
            $this->data['reportpage'] = 'yes';

            $user_id = $staff_id;
            $user = User::find($staff_id);
            if (!is_object($user)) {
                return back()->with('error', 'invalid user');
            }
            $company = Company::find($user->company_id);
            if (!is_object($company)) {
                return back()->with('error', 'invalid company');
            }


            if (isset($_GET['fromDate']) && isset($_GET['toDate'])) {
                $fromDate = $_GET['fromDate'];
                $toDate = $_GET['toDate'];

                $this->data['completed_courses'] = Course_user::where('user_id', $user_id)
                    ->with('course')
                    ->whereBetween('assigned_date', [$fromDate, $toDate])
                    ->where('status_id', Status::getId('completed'))
                    ->count();


                $this->data['incomplete_courses'] = Course_user::where('user_id', $user_id)
                    ->with('course')
                    ->whereBetween('assigned_date', [$fromDate, $toDate])
                    ->where('status_id', Status::getId('uncompleted'))
                    ->count();


                //get total quiz questions
                $quiz_questions = Quiz_result::where('user_id', $user_id)
                    ->whereNotNull('quiz_id')
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->groupBy(['quiz_id', 'user_id'])
                    ->orderBy('id', 'desc')
                    ->get();

                //get most active day
                $active_log = DB::table('course_tracker')
                    ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->groupByRaw(DB::raw("DAY(`created_at`)"))
                    ->orderBy('user_timespent', 'desc')
                    ->first();


                //hours spent on learning in the past one week
                $learning_hours = DB::table('course_tracker')
                    ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                    ->where('user_id', Auth::id())
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->first();


                //get average procrastination
                $procrastination = DB::table('course_user')
                    ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                    ->where('user_id', '=', Auth::id())
                    ->where('company_id', '=', $company->id)
                    ->whereBetween('assigned_date', [$fromDate, $toDate])
                    ->whereNotNull('assigned_date')
                    ->whereNotNull('start_date')
                    ->groupBy('course_id')
                    ->get();
            } else {


                $this->data['completed_courses'] = Course_user::where('user_id', $user_id)
                    ->with('course')
                    ->where('status_id', Status::getId('completed'))
                    ->count();


                $this->data['incomplete_courses'] = Course_user::where('user_id', $user_id)
                    ->with('course')
                    ->where('status_id', Status::getId('uncompleted'))
                    ->count();


                //get total quiz questions
                $quiz_questions = Quiz_result::where('user_id', $user_id)
                    ->whereNotNull('quiz_id')
                    ->groupBy(['quiz_id', 'user_id'])
                    ->orderBy('id', 'desc')
                    ->get();

                //get most active day
                $currentDateTime = Carbon::now();
                $newDateTime = Carbon::now()->subDays(7);
                $monthAgo = Carbon::now()->subDays(30);

                $endDate = $currentDateTime->format('Y-m-d');
                $startDate = $newDateTime->format('Y-m-d');
                $monthAgoDate = $monthAgo->format('Y-m-d');


                //get most active day
                $active_log = DB::table('course_tracker')
                    ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                    ->where('created_at', '>', $monthAgoDate)
                    ->groupByRaw(DB::raw("DAY(`created_at`)"))
                    ->orderBy('user_timespent', 'desc')
                    ->first();


                //hours spent on learning in the past one week
                $learning_hours = DB::table('course_tracker')
                    ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
                    ->where('user_id', Auth::id())
                    ->where('created_at', '>', $startDate)
                    ->first();

                //get average procrastination
                $procrastination = DB::table('course_user')
                    ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                    ->where('user_id', '=', Auth::id())
                    ->where('company_id', '=', $company->id)
                    ->where('assigned_date', '>', $monthAgoDate)
                    ->whereNotNull('assigned_date')
                    ->whereNotNull('start_date')
                    ->groupBy('course_id')
                    ->get();
            }

            //most active day
            if (is_object($active_log)) {
                $this->data['most_active_day'] = date('D', strtotime($active_log->created_at));
            } else {
                $this->data['most_active_day'] = "Nil";
            }

            //quiz
            $totalQuizQuestion = 0;
            $totalCorrectQuizQuestion = 0;
            $totalWrongQuizQuestion = 0;
            if (is_object($quiz_questions)) {
                foreach ($quiz_questions as $qq) {
                    $totalQuizQuestion += $qq->total;
                    $totalCorrectQuizQuestion += $qq->correct;
                    $totalWrongQuizQuestion += $qq->wrong;
                }
            }

            $this->data['totalQuizQuestion'] = $totalQuizQuestion;
            $this->data['totalCorrectQuizQuestion'] = $totalCorrectQuizQuestion;
            $this->data['totalWrongQuizQuestion'] = $totalWrongQuizQuestion;

            //learning hours
            $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
            $this->data['learning_hours'] = number_format($this->data['learning_hours'], 2, '.', ',');


            //procrastination
            $total = count($procrastination);
            $sumProcrastination = 0;
            if (is_object($procrastination)) {
                foreach ($procrastination as $item) {
                    $sumProcrastination += $item->days;
                }
            }

            if ($sumProcrastination == 0) {
                $this->data['avg_procrastination'] = 0;
            } else {
                if ($total == 0)
                    $total = 1;

                $this->data['avg_procrastination'] = floor($sumProcrastination / $total);
            }


            return view('company_admin.staff.staff_report')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }


    public function group(Request $request, $group_id)
    {
        try {
            $group = Group::where('id', $group_id)->has('company')->first();

            if (!is_object($group)) {
                session(['error' => 'Group does not exist']);
                return back();
            }

            $this->data['company'] = $company = $group->company;

            $this->data['reportpage'] = 'yes';


            $this->data['staff'] = Group_staff::where('group_id', $group_id)
                ->with('user')
                ->has('user')
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);


            $this->data['course'] = Course_group::where('group_id', $group_id)
                ->with('course')
                ->has('course')
                ->orderBy('id', 'desc')
                ->get();

            return view('company_admin.report.group_report')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
