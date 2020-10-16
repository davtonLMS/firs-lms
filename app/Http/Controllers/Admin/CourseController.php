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
use App\Models\Module;
use App\Models\Resource;
use App\Models\Topic;
use App\Models\Videotype;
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
                $slug = Str::slug($request->input('name'));
                $is_exist = Course::where('slug',$slug)->first();

                if(!is_object($is_exist))
                {


                    $cost = $request->input('course_cost');

                    $course = new Course();
                    $course->name = $request->input('name');
                    $course->slug = $slug;
                    $course->category_id = $request->input('category_id');
                    $course->synopsis = $request->input('synopsis');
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
//                        session(['success'=>'Add Course Content']);
//                        return redirect('course/addcontent/'.$course->id);

                        session(['success'=>'Add Course Modules']);
                        return redirect('course/modules/'.$course->id);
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
            $data = file_get_contents_curl($path);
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

    public function saveContent(Request $request, $course_id)
    {
        try
        {
            $course = Course::find($course_id);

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

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function saveTopic(Request $request, $course_id)
    {
        try
        {
            $course = Course::find($course_id);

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

    public function preview(Request $request, $course_id)
    {
        try
        {
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);
            if(!is_object($course)){
                session(['error'=>'Course does not exist!']);
                return redirect('courses');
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
                return redirect('course/detail/'.$course_id);
            }



            return view('admin.course.course_preview')->with($this->data);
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

    public function modules(Request $request, $course_id)
    {
        try {

            $this->data['modules'] = Module::where('course_id',$course_id)->paginate($this->page_count);
            $this->data['course'] = $course = Course::find($course_id);

            if(isset($_POST) && !empty($_POST)){
                $module = new Module();
                $module->course_id = $course_id;
                $module->name = $request->input('name');
                $module->slug = Str::slug($request->input('name'));
                $module->position = $request->input('position');
                $module->save();

                if($module){
                    session(['success'=>'Module added']);
                    return back();
                }
            }

            return view('admin.course.course_modules')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function topics(Request $request, $module_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['topics'] = Topic::where('module_id',$module_id)->paginate($this->page_count);
            $this->data['module'] = $module = Module::find($module_id);
            $this->data['module_id'] = $module_id;

            if(isset($_POST) && !empty($_POST)){
                $topic = new Topic();
                $topic->course_id = $module->course_id;
                $topic->module_id = $module->id;
                $topic->name = $request->input('name');
                $topic->slug = Str::slug($request->input('name'));
                $topic->position = $request->input('position');
                $topic->save();

                if($topic){
                    session(['success'=>'Topic added']);
                    return back();
                }
            }

            return view('admin.course.course_topics')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function resources(Request $request, $topic_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['resources'] = Resource::where('topic_id',$topic_id)
                ->has('category')
                ->paginate($this->page_count);
            $this->data['topic'] = $topic = Topic::find($topic_id);
            $this->data['topic_id'] = $topic_id;
            $this->data['module_id'] = $topic->module_id;
            $this->data['videotype'] = Videotype::all();
            $this->data['add_resource'] = 'yes';



            if(isset($_POST) && !empty($_POST)){

                $resource = new Resource();
                $resource->user_id = Auth::id();
                $resource->course_id = $topic->course_id;
                $resource->module_id = $topic->module_id;
                $resource->topic_id = $topic->id;
                $resource->primary = $request->input('primary_content');
                $resource->name = $request->input('name');
                $resource->slug = Str::slug($request->input('name'));

                if ($request->hasFile('scorm_file')) {
                    if ($request->file('scorm_file')->isValid()) {
                        $path = $request->file('scorm_file')->store('');

                        $cat_id = Category::getId('scorm');

                        $category_id = is_null($cat_id) ? 0 : $cat_id;
                        $resource->category_id = $category_id;
                        $resource->content = 'images/'.$path;
                        $resource->save();
                    }
                }

                if ($request->hasFile('document_file')) {
                    if ($request->file('document_file')->isValid()) {
                        $path = $request->file('document_file')->store('');

                        $cat_id = Category::getId('document');

                        $category_id = is_null($cat_id) ? 0 : $cat_id;

                        $resource->category_id = $category_id;
                        $resource->content = 'images/'.$path;
                        $resource->save();
                    }
                }

                $video_content = $request->input('videotype_slug');

                if(!is_null($video_content)){
                    $cat_id = Category::getId('video');
                    $videotype = Videotype::where('slug',$request->input('videotype_slug'))->first();

                    $category_id = is_int($cat_id) ? $cat_id : 0;
                    $videotype_id = is_object($videotype) ? $videotype->id : 0;

                    $resource->videotype_id = $videotype_id;
                    $resource->category_id = $category_id;
                    $resource->content = $request->input('content');
                    $resource->save();
                }

                if($resource){
                    session(['success'=>'Resource added to topic']);
                    return back();
                }
            }

            return view('admin.course.topics_resources')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
