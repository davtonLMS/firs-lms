<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Import\ExcelImport;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Module;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class QuizController extends Controller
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
        $this->data['pagename'] = 'courses';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Manage Quizzes';

            $this->data['reportpage'] = 'yes';
            $this->data['quiz'] = Quiz::orderBy('id','desc')->where('course_id',$course_id)->paginate($this->page_count);
            $this->data['course_id'] = $course_id;

            return view('admin.quiz.quiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function questions(Request $request, $quiz_id)
    {
        try
        {
            $this->data['title'] = 'Manage Quiz Questions';

            $this->data['reportpage'] = 'yes';
            $this->data['questions'] = Question::where('quiz_id',$quiz_id)->get();
            $this->data['quiz_id'] = $quiz_id;
            $this->data['quiz'] = Quiz::find($quiz_id);

            return view('admin.quiz.questions')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


    public function add(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Manage Quiz';

            $this->data['reportpage'] = 'yes';
            $this->data['course'] = $course = Course::find($course_id);
            $this->data['modules'] = $course->modules;
            $this->data['quiz'] = Quiz::orderBy('id','desc')->paginate($this->page_count);

            return view('admin.quiz.addQuiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addQuiz(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Quizzes';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['modules'] = $course->modules;

            return view('admin.quiz.addQuiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addBatchQuiz(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Quizzes';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['modules'] = $course->modules;

            return view('admin.quiz.addBatchQuiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function uploadBatchQuiz(Request $request, $course_id)
    {
        try {

            $company = $request->tenant;

            $quiz = new Quiz();
            $quiz->course_id = $course_id;

            if($request->input('section') =='course')
            {
                $course = Course::find($course_id);
                $quiz->name = "Quiz: ".$course->name;
            } else {
                //quiz is a module
                $module = Module::find($request->input('section'));
                $quiz->module_id = $request->input('section');
                $quiz->name = "Module Quiz: ".$module->name;
            }

            $quiz->duration = $request->input('duration') ?? 0;
            $quiz->save();
            $quiz_id = $quiz->id;


            if($request->hasFile('excel')){

                $rows = Excel::toArray(new ExcelImport(), request()->file('excel'));

                if(is_array($rows[0])){
                    $i=0; foreach ($rows[0] as $item) {
                        # code...
                        if($i > 0){

                            $questionString = $item[1];
                            $option_a = $item[2];
                            $option_b  = $item[3];
                            $option_c = $item[4];
                            $option_d = $item[5];
                            $answer = $item[6];

                            if(!in_array(strtolower($answer), array('a','b','c','d'))){
                                continue;
//                                return back()->with('error','the answer must be a,b,c or d');
                            }

                            if(!is_null($questionString))
                            {
                                //add question
                                $question = new Question();
                                $question->quiz_id = $quiz_id;
                                $question->question = $questionString;
                                $question->save();

                                //save the options
                                $inputdata = [
                                    [
                                        'question_id'=>$question->id,
                                        'key'=> 'option_a',
                                        'value'=>$option_a,
                                        'created_at'=>date('Y-m-d h:i:s'),
                                        'updated_at'=>date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id'=>$question->id,
                                        'key'=> 'option_b',
                                        'value'=>$option_b,
                                        'created_at'=>date('Y-m-d h:i:s'),
                                        'updated_at'=>date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id'=>$question->id,
                                        'key'=> 'option_c',
                                        'value'=>$option_c,
                                        'created_at'=>date('Y-m-d h:i:s'),
                                        'updated_at'=>date('Y-m-d h:i:s'),
                                    ],

                                    [
                                        'question_id'=>$question->id,
                                        'key'=> 'option_d',
                                        'value'=>$option_d,
                                        'created_at'=>date('Y-m-d h:i:s'),
                                        'updated_at'=>date('Y-m-d h:i:s'),
                                    ],

                                ];

                                Option::insert($inputdata);

                                switch (strtolower($answer)){
                                    case "a":
                                        $correct_option = Option::where('question_id',$question->id)
                                            ->where('key','option_a')->first();
                                        break;

                                    case "b":
                                        $correct_option = Option::where('question_id',$question->id)
                                            ->where('key','option_b')->first();
                                        break;

                                    case "c":
                                        $correct_option = Option::where('question_id',$question->id)
                                            ->where('key','option_c')->first();
                                        break;

                                    case "d":
                                        $correct_option = Option::where('question_id',$question->id)
                                            ->where('key','option_d')->first();
                                        break;
                                }

                                if(is_object($correct_option)){
                                    $question->option_id = $correct_option->id;
                                    $question->save();
                                }
                            }
                        }
                        $i++;}

                    return redirect('course/quiz/'.$course_id)->with('success','quiz saved');
                }
            }

            return back()->with('success','Quiz uploaded');

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function saveQuiz(Request $request, $course_id)
    {
        try
        {
            $company = $request->tenant;

            $course = Course::find($course_id);
            $course->modules;

            if(isset($_GET['qid'])){
                $quiz_id = $_GET['qid'];
            } else {

                $quiz = new Quiz();
                $quiz->course_id = $course_id;

                if($request->input('section') =='course')
                {
                    $quiz->name = "Quiz: ".$course->name;
                } else {
                    //quiz is a module
                    $module = Module::find($request->input('section'));
                    $quiz->module_id = $request->input('section');
                    $quiz->name = "Module Quiz: ".$module->name;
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
                    'question_id'=>$question->id,
                    'key'=> 'option_a',
                    'value'=>$request->input('option_a'),
                    'created_at'=>date('Y-m-d h:i:s'),
                    'updated_at'=>date('Y-m-d h:i:s'),
                ],

                [
                    'question_id'=>$question->id,
                    'key'=> 'option_b',
                    'value'=>$request->input('option_b'),
                    'created_at'=>date('Y-m-d h:i:s'),
                    'updated_at'=>date('Y-m-d h:i:s'),
                ],

                [
                    'question_id'=>$question->id,
                    'key'=> 'option_c',
                    'value'=>$request->input('option_c'),
                    'created_at'=>date('Y-m-d h:i:s'),
                    'updated_at'=>date('Y-m-d h:i:s'),
                ],

                [
                    'question_id'=>$question->id,
                    'key'=> 'option_d',
                    'value'=>$request->input('option_d'),
                    'created_at'=>date('Y-m-d h:i:s'),
                    'updated_at'=>date('Y-m-d h:i:s'),
                ],

            ];

            Option::insert($inputdata);

            //update question with correct option
            $correct_option = Option::where('question_id',$question->id)
                ->where('key',$request->input('correct_option'))
                ->first();

            if(is_object($correct_option)){
                $question->option_id = $correct_option->id;
                $question->save();
            }

            return redirect('addquiz/'.$course_id.'?qid='.$quiz_id)->with('success','Question saved, add more');

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function edit(Request $request, $quiz_id)
    {
        try
        {
            $this->data['title'] = 'Edit Quiz';

//            $this->data['reportpage'] = 'yes';
            $this->data['quiz'] = Quiz::find($quiz_id);
            $this->data['course'] = Course::find($this->data['quiz']->course_id);

            return view('admin.quiz.edit_quiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editQuestion(Request $request, $question_id)
    {
        try
        {
            $this->data['title'] = 'Edit Question';

//            $this->data['reportpage'] = 'yes';
            $this->data['question'] = $question = Question::find($question_id);
            $this->data['option_a'] = Option::where('question_id',$question_id)
                ->where('key','option_a')
                ->first();

            $this->data['option_b'] = Option::where('question_id',$question_id)
                ->where('key','option_b')
                ->first();

            $this->data['option_c'] = Option::where('question_id',$question_id)
                ->where('key','option_c')
                ->first();

            $this->data['option_d'] = Option::where('question_id',$question_id)
                ->where('key','option_d')
                ->first();

            $this->data['answer'] = $this->data['question']->answer;

            if(isset($_POST) && !empty($_POST))
            {


                $question = Question::find($question_id);
                $question->question = $request->input('question');
                $question->save();

                $option_a = Option::where('key','option_a')
                    ->where('question_id',$question_id)
                    ->first();

                if(is_object($option_a)){
                    $option_a->value = $request->input('option_a');
                    $option_a->save();
                }

                $option_b = Option::where('key','option_b')
                    ->where('question_id',$question_id)
                    ->first();

                if(is_object($option_b)){
                    $option_b->value = $request->input('option_b');
                    $option_b->save();
                }

                $option_c = Option::where('key','option_c')
                    ->where('question_id',$question_id)
                    ->first();

                if(is_object($option_c)){
                    $option_c->value = $request->input('option_c');
                    $option_c->save();
                }

                $option_d = Option::where('key','option_d')
                    ->where('question_id',$question_id)
                    ->first();

                if(is_object($option_d)){
                    $option_d->value = $request->input('option_d');
                    $option_d->save();
                }

                //update question with correct option
                $correct_option = Option::where('question_id',$question->id)
                    ->where('key',$request->input('correct_option'))
                    ->first();

                if(is_object($correct_option)){
                    $question->option_id = $correct_option->id;
                    $question->save();
                }


                return redirect('quiz/questions/'.$question->quiz_id)->with('success','question updated successfully!');

            }

            return view('admin.quiz.edit_question')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
