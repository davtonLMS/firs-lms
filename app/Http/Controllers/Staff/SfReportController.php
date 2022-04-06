<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Course_user;
use App\Models\Quiz;
use App\Models\Quiz_result;
use App\Models\Status;
use App\Models\Time_tracker;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SfReportController extends Controller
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
        $this->data['pagename'] = 'report';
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
            $user = Auth::user();

            $this->data['company'] = $company = $request->tenant;

            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)->has('course')->get();

            if(isset($_GET['fromDate']) && isset($_GET['toDate']))
            {
                $this->getFilteredDta($_GET, $company, $user_id);
            } else {
                $this->getData($company, $user_id);
            }

            $this->data['pagename'] = 'report';


            $staffRecords = Course_user::where('company_id',$company->id)
            ->where('user_id',$user_id)
            ->has('course');

//            if(isset($_GET['fromDate']) && isset($_GET['toDate'])){
//                if(!empty($_GET['fromDate']) && !empty($_GET['toDate']))
//                    $staffRecords->whereBetween('created_at',[$_GET['fromDate'], $_GET['toDate']]);
//            }


            $staffs = $staffRecords->get();

            $complete_status_id = Status::getId('completed');
            $incomplete_status_id = Status::getId('uncompleted');

            $courseStaffs = array();
            for($i=0; $i<count($staffs); $i++)
            {
                $item = $staffs[$i];

                $array['i'] = $i+1;
                $array['id'] = $item->id;
                $array['courseName'] = $item->course->name;

                $array['created_at'] = $item->created_at;

//                $quiz_results = Quiz_result::where('company_id', $company->id)
//                    ->where('course_id',$item->course_id)
//                    ->where('user_id',$user_id)
//                    ->has('company')
//                    ->has('quiz')
//                    ->has('course')
//                    ->has('user')
//                    ->orderBy('percent','desc')
//                    ->groupBy('quiz_id')
//                    ->get();
//
//
//                $totalScore = 0;
//                foreach ($quiz_results as $qui)
//                {
//                    $totalScore = $totalScore + $qui->percent;
//                }
//
//                $resultCount = count($quiz_results);
//
//                if($resultCount == 0)
//                {
//                    $array['score'] = 'Nil';
//                } else {
//                    $array['score'] = $totalScore / $resultCount;
//                }

                $array['score'] = $item->score;


                //get grade status
                if($item->passmark > $item->score){
                    $array['grade'] = 'Failed';
                } else {
                    $array['grade'] = 'Pass';
                }

//                if(is_object($item->status))
//                {
                    $array['status'] = is_object($item->status) ? $item->status->name : '';
//                } else {
//                    $array['status'] = '';
//                }

                array_push($courseStaffs, $array);
            }

            $this->data['courseStaffs'] = $courseStaffs;

            return view('staff.report.sf_report_new')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function getData($company, $user_id)
    {


        $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
            ->with('course')
            ->where('status_id',Status::getId('completed'))
            ->count();


        $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
            ->with('course')
            ->where('status_id',Status::getId('uncompleted'))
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
        $currentDateTime = Carbon::now();
        $newDateTime = Carbon::now()->subDays(7);
        $monthAgo = Carbon::now()->subDays(30);

        $endDate = $currentDateTime->format('Y-m-d');
        $startDate = $newDateTime->format('Y-m-d');
        $monthAgoDate = $monthAgo->format('Y-m-d');

        //get most active day
        $active_log = DB::table('course_tracker')
            ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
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
            ->where('user_id',Auth::id())
            ->where('created_at', '>',$startDate)
            ->first();

        $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
        $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

        //get average procrastination
        $procrastination = DB::table('course_user')
            ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
            ->where('user_id','=', Auth::id())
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

    }

    public function getFilteredDta($getData, $company, $user_id)
    {
        if(isset($getData['fromDate']) && isset($getData['toDate']))
        {
            $fromDate = $getData['fromDate'];
            $toDate = $getData['toDate'];
            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('completed'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->whereBetween('assigned_date',[$fromDate, $toDate])
                ->where('status_id',Status::getId('uncompleted'))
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


            $active_log = DB::table('course_tracker')
                ->select(DB::raw('sum(timespent) as user_timespent, created_at'))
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
                ->where('user_id',Auth::id())
//                    ->where('created_at', '>',$startDate)
                ->whereBetween('created_at',[$fromDate, $toDate])
                ->first();

            $this->data['learning_hours'] = $learning_hours->user_timespent / 60;
            $this->data['learning_hours'] = number_format($this->data['learning_hours'],2,'.',',');

            //get average procrastination
            $procrastination = DB::table('course_user')
                ->select(DB::raw('DATEDIFF(start_date, assigned_date) AS days'))
                ->where('user_id','=', Auth::id())
                ->where('company_id','=', $company->id)
//                    ->where('assigned_date','>',$monthAgoDate)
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

    public function takeCourse(Request $request, $slug)
    {
        try {


            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::where('slug',$slug)->first();
            if(!is_object($course)){
                session(['error'=>'Course does not exist!']);
                return back();
            }

            $this->data['modules'] = $course->modules;

            $this->data['preview_page'] = 'yes';

            //get first course module
            $module = $course->modules()->orderBy('position','asc')->first();

            if(is_object($module)) {
                if (is_object($module->topics)) {
                    //get first module's topic
                    $topic = $module->topics()->first();

                    //get topic's primary content
                    $primary_content = $topic->pryResource;

                    if (is_object($primary_content)) {
                        $this->data['primary_content'] = $primary_content;
                    } else {
                        $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                    }
                } else {
                    $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                }
            } else {
                session(['error'=>'Course has no modules yet']);
                return back();
            }

            return view('staff.course.take_course')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
