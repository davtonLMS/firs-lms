<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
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
use App\Models\Quiz;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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


    public function add(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Reports';

            $this->data['reportpage'] = 'yes';
            $this->data['quiz'] = Quiz::orderBy('id','desc')->paginate($this->page_count);

            return view('admin.quiz.addquiz')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
