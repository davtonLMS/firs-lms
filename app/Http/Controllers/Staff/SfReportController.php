<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Course_user;
use App\Models\Quiz;
use App\Models\Quiz_result;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

            $this->data['company'] = $company = $request->tenant;

            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)->has('course')->get();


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

            return view('staff.report.sf_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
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
