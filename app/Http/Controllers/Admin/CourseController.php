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
use App\Models\Topic;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CourseController extends Controller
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
        try
        {
            $this->data['title'] = 'Manage Courses';

            $this->data['courses'] = Course::orderBy('id','desc')->has('category')->paginate($this->page_count);

            return view('admin.course.courses')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


    public function add(Request $request)
    {
        try
        {
            $this->data['title'] = 'Add Course';

            $this->data['courses'] = Course::orderBy('id','desc')->paginate($this->page_count);
            $this->data['category'] = Category::where('group','course')->get();


            $this->data['addcoursepage'] = 'yes';

            if(isset($_POST) && !empty($_POST))
            {

//                dd($_POST);
                //add company
                $slug = Str::slug($request->input('name'));
                $is_exist = Course::where('slug',$slug)->first();

                if(!is_object($is_exist))
                {


                    $cost = str_replace($request->input('cost'), ",", "");
                    $course = new Course();
                    $course->name = $request->input('name');
                    $course->slug = $slug;
                    $course->category_id = $request->input('category_id');
                    $course->description = $request->input('description');
                    $course->retake = $request->input('retake');
                    $course->quiz_attempt = $request->input('quiz_attempt');
                    $course->passmark = $request->input('passmark');
                    $course->cost = $cost;

                    $course->minimum_order = $request->input('minimum_order');


                    if ($request->hasFile('image')) {
                        if ($request->file('image')->isValid()) {
                            $path = $request->file('image')->store('');
                            $course->image = 'images/'.$path;
                        }
                    }

                    $course->save();

                    if($course){
                        session(['success'=>'Add Course Content']);
                        return redirect('course/addcontent/'.$course->id);
                    } else {
                        session(['error'=>'Unable to add course']);
                        return redirect('course/add');
                    }


                } else {
                    session(['error'=>'Course already exists']);
                    return back();
                }

            }

            return view('admin.course.add_course')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function edit(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Edit Course';

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['category'] = Category::where('group','course')->get();

            $path = asset($course->image);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $this->data['b64'] = 'data:image/' . $type . ';base64,' . base64_encode($data);


            $this->data['addcoursepage'] = 'yes';

            if(isset($_POST) && !empty($_POST))
            {

                $slug = Str::slug($request->input('name'));
                $cost = str_replace($request->input('cost'), ",", "");
                $course->name = $request->input('name');
                $course->slug = $slug;
                $course->category_id = $request->input('category_id');
                $course->description = $request->input('description');
                $course->retake = $request->input('retake');
                $course->quiz_attempt = $request->input('quiz_attempt');
                $course->passmark = $request->input('passmark');
                $course->cost = $cost;

                $course->minimum_order = $request->input('minimum_order');


                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $course->image = 'images/'.$path;
                    }
                }

                $course->save();

                if($course){
                    session(['success'=>'Course edited']);
                    return redirect('course/detail/'.$course->id);
                } else {
                    session(['error'=>'Unable to add course']);
                    return redirect('course/add');
                }


//                } else {
//                    session(['error'=>'Course already exists']);
//                    return back();
//                }

            }

            return view('admin.course.add_course')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addcontent(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Add Course Content';
            $this->data['course'] = Course::find($course_id);

            if(!is_object($this->data['course'])){
                session(['error'=>'Course not found']);
                return back();
            }

            $this->data['topics'] = Topic::where('course_id',$course_id)->get();

            $this->data['add_course_content'] = 'yes';

            if(isset($_POST) && !empty($_POST))
            {
                $slug = Str::slug($request->input('topic'));

                $is_exist = Topic::where('slug',$slug)->first();

                if(!is_object($is_exist)){
                    $topic = new Topic();
                    $topic->user_id = Auth::id();
                    $topic->course_id = $course_id;
                    $topic->name = $request->input('topic');
                    $topic->slug = $slug;
                    $topic->save();

                    if($topic){
                        session(['success'=>'Topic added']);
                        return back();
                    }
                } else {
                    session(['error'=>'Course already exists']);
                    return back();
                }

            }

            return view('admin.course.addcontent')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function library(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Company Reports';

            return view('admin.course.library')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function detail(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Preview';

            $this->data['course'] = Course::find($course_id);

            return view('admin.course.course_detail')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function report(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Preview';

            $this->data['course_report_page'] = 'yes';

            return view('admin.course.course_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function topics(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Preview';

            return view('admin.course.course_topic')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
