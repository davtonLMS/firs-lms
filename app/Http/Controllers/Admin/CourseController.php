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
use App\Models\Course_assignment_type;
use App\Models\Course_company;
use App\Models\Course_type;
use App\Models\Course_user;
use App\Models\Course_view;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Learning_path;
use App\Models\Learning_path_course;
use App\Models\Learning_path_level;
use App\Models\Learning_path_staff;
use App\Models\Mail;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\Resource;
use App\Models\Role;
use App\Models\Scorm_type;
use App\Models\Topic;
use App\Models\Videotype;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use ZipArchive;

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
        $this->data['m'] = setRow($this->page_count);
        $this->data['n'] = setRow($this->page_count);
        $this->data['pagename'] = 'courses';
    }

    /**
     * Show the application dashboard. 
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {
            $this->data['title'] = 'Manage Courses';
            $this->data['all_companies'] = Company::all();
            $this->data['all_categories'] = Category::where('group', 'course')->get();


            if (count($_GET) > 0) {


                if (isset($_GET['comp']) && !empty($_GET['comp'])) {
                    $this->data['courses'] = Course::orderBy('id', 'desc')
                        ->with('category')
                        ->where('company_id', $_GET['comp'])
                        ->with('type')
                        ->get();


                    $this->data['learning_paths'] = Learning_path::where('company_id', $_GET['comp'])->paginate($this->page_count);

                    $this->data['categories'] = Category::where('company_id', $_GET['comp'])
                        ->where('group', 'course')
                        ->get();
                }

                if (isset($_GET['cat']) && !empty($_GET['cat'])) {
                    if ($_GET['cat'] == 'davton') {
                        $this->data['courses'] = Course::orderBy('id', 'desc')
                            ->with('category')
                            ->whereNull('company_id')
                            ->with('type')
                            ->get();
                    } else {
                        $this->data['courses'] = Course::orderBy('id', 'desc')
                            ->with('category')
                            ->whereNotNull('company_id')
                            ->with('type')
                            ->get();
                    }

                    $this->data['learning_paths'] = Learning_path::whereNull('company_id')->paginate($this->page_count);

                    $this->data['categories'] = Category::whereNull('company_id')
                        ->where('group', 'course')
                        ->get();
                }

                if (isset($_GET['sd']) && isset($_GET['ed'])) {
                    $fromDate = $_GET['sd'];
                    $toDate = $_GET['ed'];
                    $this->data['courses'] = Course::orderBy('id', 'desc')
                        ->with('category')
                        ->with('type')
                        ->whereBetween('created_at', [$fromDate, $toDate])
                        ->get();

                    $this->data['learning_paths'] = Learning_path::whereNull('company_id')
                        ->whereBetween('created_at', [$fromDate, $toDate])
                        ->get();

                    $this->data['categories'] = Category::whereNull('company_id')
                        ->where('group', 'course')
                        ->whereBetween('created_at', [$fromDate, $toDate])
                        ->get();
                }
            } else {
                $this->data['courses'] = Course::orderBy('id', 'desc')
                    ->with('category')
                    ->with('type')
                    ->get();

                $this->data['learning_paths'] = Learning_path::whereNull('company_id')->paginate($this->page_count);

                $this->data['categories'] = Category::whereNull('company_id')
                    ->where('group', 'course')
                    ->get();
            }



            $this->data['course_page'] = 'yes';

            return view('admin.course.courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function add(Request $request)
    {
        try {
            $this->data['title'] = 'Add Course';

            $this->data['courses'] = Course::orderBy('id', 'desc')->paginate($this->page_count);
            $this->data['category'] = Category::where('group', 'course')->get();


            $this->data['addcoursepage'] = 'yes';

            if (isset($_POST) && !empty($_POST)) {
                $slug = Str::slug($request->input('name'));
                $is_exist = Course::where('slug', $slug)->first();

                if (!is_object($is_exist)) {


                    $cost = $request->input('course_cost');

                    $course = new Course();
                    $course->name = $request->input('name');
                    $course->slug = $slug;
                    $course->course_type_id = Course_type::getId('non-scorm');
                    $course->category_id = $request->input('category_id');
                    $course->synopsis = $request->input('synopsis');
                    $course->description = $request->input('description');
                    //                    $course->duration = $request->input('duration');
                    $course->retake = $request->input('retake');
                    $course->quiz_attempt = $request->input('quiz_attempt');
                    $course->passmark = $request->input('passmark');
                    $course->cost = $cost;

                    $course->minimum_order = $request->input('minimum_order');


                    if ($request->hasFile('image')) {
                        if ($request->file('image')->isValid()) {
                            $path = $request->file('image')->store('');
                            $course->image = 'images/' . $path;
                        }
                    }

                    $course->save();

                    if ($course) {
                        //                        session(['success'=>'Add Course Content']);
                        //                        return redirect('course/addcontent/'.$course->id);

                        session(['success' => 'Add Course Modules']);
                        return redirect('course/modules/' . $course->id);
                    } else {
                        session(['error' => 'Unable to add course']);
                        return redirect('course/add');
                    }
                } else {
                    session(['error' => 'Course already exists']);
                    return back();
                }
            }

            return view('admin.course.add_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addScormView(Request $request)
    {
        try {
            $this->data['title'] = 'Add Course';

            $this->data['courses'] = Course::orderBy('id', 'desc')->paginate($this->page_count);
            $this->data['category'] = Category::where('group', 'course')->get();


            $this->data['addcoursepage'] = 'yes';
            $this->data['scorm_type'] = Scorm_type::all();

            return view('admin.course.add_scorm')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    //post method
    public function addScorm(Request $request)
    {
        try {

            $slug = Str::slug($request->input('name'));
            $is_exist = Course::where('slug', $slug)->first();

            $course = new Course();

            if ($request->hasFile('zipfile')) {

                if ($request->file('zipfile')->isValid()) {
                    $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');
                    $course->zippath = 'scorm_zip/' . $zippath;

                    $zip = new ZipArchive;
                    $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                    $zip->open($zip_file);

                    $xml_exist = false;
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $stat = $zip->statIndex($i);
                        if (basename($stat['name']) == 'imsmanifest.xml') {
                            $xml_exist = true;
                        }
                    }


                    if ($xml_exist == false) {
                        //delete zip folder
                        unlink($zippath);
                        return back()->with('error', 'zip file is not a valid scorm package');
                    }
                }
            }

            $cost = $request->input('course_cost');

            $course->name = $request->input('name');
            $course->slug = $slug;
            $course->course_type_id = Course_type::getId('scorm');
            $course->category_id = $request->input('category_id');
            $course->synopsis = $request->input('synopsis');
            $course->scorm_type_id = $request->input('scorm_type_id');
            $course->description = $request->input('description');
            //            $course->duration = $request->input('duration');
            $course->retake = $request->input('retake');
            $course->quiz_attempt = $request->input('quiz_attempt');
            $course->passmark = $request->input('passmark');
            $course->cost = $cost;

            $course->minimum_order = $request->input('minimum_order');


            if ($request->hasFile('image')) {
                if ($request->file('image')->isValid()) {
                    $path = $request->file('image')->store('');
                    $course->image = 'images/' . $path;
                }
            }

            $course->save();

            if ($course) {

                $zip = new ZipArchive;
                $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                if ($zip->open($zip_file) === TRUE) {
                    $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                    $zip->extractTo($unzip_path);
                    $zip->close();
                }

                //add quiz record
                $quiz = new Quiz();
                $quiz->course_id = $course->id;
                $quiz->name = 'Quiz: ' . $course->name;
                $quiz->save();



                return redirect('courses')->with('success', 'course added successfully!');
            } else {
                return redirect('course/addscorm')->with('error', 'Unable to add course');
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function edit(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Edit Course';

            $this->data['course'] = $course = Course::find($course_id);
            $this->data['category'] = Category::where('group', 'course')->get();

            $path = asset($course->image);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents_curl($path);
            $this->data['b64'] = 'data:image/' . $type . ';base64,' . base64_encode($data);


            $this->data['addcoursepage'] = 'yes';

            if (isset($_POST) && !empty($_POST)) {

                $slug = Str::slug($request->input('name'));
                $cost = str_replace($request->input('cost'), ",", "");
                $course->name = $request->input('name');
                $course->slug = $slug;
                $course->category_id = $request->input('category_id');
                $course->description = $request->input('description');
                $course->duration = $request->input('duration');
                $course->retake = $request->input('retake');
                $course->quiz_attempt = $request->input('quiz_attempt');
                $course->passmark = $request->input('passmark');
                $course->cost = $cost;
                $course->minimum_order = $request->input('minimum_order');


                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $course->image = 'images/' . $path;
                    }
                }

                $course->save();

                if ($course) {
                    session(['success' => 'Course edited']);
                    return redirect('course/detail/' . $course->id);
                } else {
                    session(['error' => 'Unable to add course']);
                    return redirect('course/add');
                }
            }

            return view('admin.course.add_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function changeScormFile(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['course'] = $course = Course::find($course_id);


            if (isset($_POST) && !empty($_POST)) {

                $zippath = '';

                $slug = Str::slug($course->name);
                if ($request->hasFile('zipfile')) {

                    if ($request->file('zipfile')->isValid()) {
                        $deleteZipPath = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug . '.zip';
                        $deleteFolderPath = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;

                        // print_r($deleteZipPath, $deleteFolderPath);
                        if (is_file($deleteZipPath)) {
                            // print_r("deleting zip file");
                            shell_exec("rm $deleteZipPath");
                        }

                        if (is_dir($deleteFolderPath)) {
                      
                            shell_exec("rm -rf $deleteFolderPath");
                        }

                        //                        dd("check");
                        // dd($request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm'));
                        $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');


                        $zip = new ZipArchive;
                        $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                        chmod($zip_file, 0777);
                        $zip->open($zip_file);


                     
                        $xml_exist = false;
                        for ($i = 0; $i < $zip->numFiles; $i++) {
                            $stat = $zip->statIndex($i);
                            if (basename($stat['name']) == 'imsmanifest.xml') {
                                $xml_exist = true;
                            }
                        }


                        if ($xml_exist == false) {
                            //delete zip folder
                            unlink($deleteZipPath);
                            return back()->with('error', 'zip file is not a valid scorm package');
                        }





                        $zip = new ZipArchive;
                        $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                        if ($zip->open($zip_file) === TRUE) {
                            $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                            $zip->extractTo($unzip_path);
                            $zip->close();
                        }
                    }
                }


                return redirect('courses')->with('success', 'scorm file is replaced successfully!');
            }


            return view('admin.course.course_changescorm')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addcontent(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Add Course Content';
            $this->data['course'] = Course::find($course_id);

            if (!is_object($this->data['course'])) {
                session(['error' => 'Course not found']);
                return back();
            }

            $this->data['topics'] = Topic::where('course_id', $course_id)->get();

            $this->data['add_course_content'] = 'yes';

            if (isset($_POST) && !empty($_POST)) {
                $slug = Str::slug($request->input('topic'));

                $is_exist = Topic::where('slug', $slug)->first();

                if (!is_object($is_exist)) {
                    $topic = new Topic();
                    $topic->user_id = Auth::id();
                    $topic->course_id = $course_id;
                    $topic->name = $request->input('topic');
                    $topic->slug = $slug;
                    $topic->save();

                    if ($topic) {
                        session(['success' => 'Topic added']);
                        return back();
                    }
                } else {
                    session(['error' => 'Course already exists']);
                    return back();
                }
            }

            return view('admin.course.addcontent')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addCategory(Request $request)
    {
        try {
            $category = new Category();
            //            $category->company_id = $company->id;
            $category->name = $request->input('category');
            $category->slug = Str::slug($request->input('category'));
            $category->group = 'course';
            $category->save();

            if ($category) {
                session(['success' => 'Category saved!']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editCategory(Request $request)
    {
        try {
            $category = Category::find($request->input('id'));
            $category->name = $request->input('name');
            $category->slug = Str::slug($request->input('name'));
            $category->group = 'course';
            $category->save();

            if ($category) {
                session(['success' => 'Category saved!']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function saveContent(Request $request, $course_id)
    {
        try {
            $course = Course::find($course_id);

            $slug = Str::slug($request->input('topic'));

            $is_exist = Topic::where('slug', $slug)->first();

            if (!is_object($is_exist)) {
                $topic = new Topic();
                $topic->user_id = Auth::id();
                $topic->course_id = $course_id;
                $topic->name = $request->input('topic');
                $topic->slug = $slug;
                $topic->save();

                if ($topic) {
                    session(['success' => 'Topic added']);
                    return back();
                }
            } else {
                session(['error' => 'Course already exists']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function saveTopic(Request $request, $course_id)
    {
        try {
            $course = Course::find($course_id);

            $slug = Str::slug($request->input('topic'));

            $is_exist = Topic::where('slug', $slug)->first();

            if (!is_object($is_exist)) {
                $topic = new Topic();
                $topic->user_id = Auth::id();
                $topic->course_id = $course_id;
                $topic->name = $request->input('topic');
                $topic->slug = $slug;
                $topic->save();

                if ($topic) {
                    session(['success' => 'Topic added']);
                    return back();
                }
            } else {
                session(['error' => 'Course already exists']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function library(Request $request)
    {
        try {
            $this->data['title'] = 'Manage Company Reports';

            return view('admin.course.library')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function detail(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Preview';

            $this->data['course'] = Course::find($course_id);

            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course_id)->count();


            return view('admin.course.course_detail')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function preview(Request $request, $course_id)
    {
        try {
            $this->data['title'] = 'Course Preview';
            $this->data['company'] = $company = $request->tenant;


            $this->data['course'] = $course = Course::find($course_id);
            $this->data['course_id'] = $course->id;
            if (!is_object($course)) {
                session(['error' => 'Course does not exist!']);
                return redirect('courses');
            }

            $this->data['modules'] = $course->modules;

            $this->data['preview_page'] = 'yes';
            $this->data['comment_page'] = 'yes';


            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();


            //check for course type
            $course_type = $course->course_type;

            if (is_object($course_type)) {
                if ($course_type->slug == 'scorm') {
                    return redirect('scormcourse/preview/' . $course->slug);
                }
            }

            //get first course module
            $module = $course->modules()->orderBy('position', 'asc')->first();

            if (is_object($module)) {
                if (is_object($module->topics)) {
                    //get first module's topic
                    $topic = $module->topics()->first();

                    //get topic's primary content
                    $primary_content = $topic->pryResource;

                    if (is_object($primary_content)) {

                        $this->data['primary_content'] = $primary_content->content;
                        if (is_object($primary_content->category)) {
                            if ($primary_content->category->slug == 'text') {
                                $this->data['primary_content'] = asset($primary_content->content);
                            }
                        }
                    } else {
                        $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                    }
                } else {
                    $this->data['primary_content'] = 'https://drive.google.com/file/d/1ctAO9CeDB_RRWn8Xm_yOVLIZG8Phl_dZ/preview';
                }
            } else {
                session(['error' => 'Course has no modules yet']);
                return redirect('course/detail/' . $course_id);
            }


            return view('admin.course.course_preview')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function scormPreview(Request $request, $slug)
    {
        try {

            $this->data['title'] = 'Course Preview';

            $this->data['course'] = $course = Course::where('slug', $slug)->with('type')->first();
            $this->data['session'] = 'uc_' . Auth::id() . time();
            $this->data['scormlog_url'] = url('api/savescormlms');

            if (!is_object($course)) {
                return back()->with('error', 'Course does not exist!');
            }

            //determine course type
            if (!is_object($course->type)) {
                return back()->with('error', 'Invalid Course type');
            }

            if ($course->type->slug != "scorm") {
                return redirect("courses")->with('error', 'unkown course type');
            }

            if (!is_object($course->scorm_type)) {
                return redirect("courses")->with('error', 'unknown scorm type');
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

                $this->data['scorm_link'] = '\scorm_zip' . DIRECTORY_SEPARATOR . $module->slug . DIRECTORY_SEPARATOR . 'index_lms.html';
                $this->data['course_name'] = $module->name;
                $this->data['module_id'] =  $module->id;
                $this->data['created_at'] = $module->created_at;
            } else {

                $this->data['scorm_link'] = '\scorm_zip' . DIRECTORY_SEPARATOR . $course->slug . DIRECTORY_SEPARATOR . 'index_lms.html';
                $this->data['course_name'] = $course->name;
                $this->data['created_at'] = $course->created_at;
            }

            $this->data['preview_page'] = 'yes';
            $this->data['scorm_page'] = 'yes';
            $this->data['course_user_id'] = 10;
            //get view count
            $this->data['view_count'] = Course_view::where('course_id', $course->id)->count();

            return view('admin.course.take_scorm_course')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function modules(Request $request, $course_id)
    {
        try {

            $this->data['modules'] = Module::where('course_id', $course_id)->paginate($this->page_count);
            $this->data['course'] = $course = Course::find($course_id);

            $this->data['scorm_module'] = false;
            $this->data['module_page'] = 'yes';

            if (is_object($course->scorm_type)) {
                if ($course->scorm_type->slug == 'module') {
                    $this->data['scorm_module'] = true;
                }
            }

            return view('admin.course.course_modules')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function addModule(Request $request, $course_id)
    {
        try {
            $course = Course::find($course_id);

            $slug = Str::slug($request->input('name')) . time();

            $scorm_zip = '';

            if (is_object($course->scorm_type)) {
                if ($course->scorm_type->slug == 'module') {
                    if ($request->hasFile('zipfile')) {

                        if ($request->file('zipfile')->isValid()) {
                            $zippath = $request->file('zipfile')->storeAs('', $slug . '.zip', 'scorm');
                            $scorm_zip = 'scorm_zip/' . $zippath;

                            $zip = new ZipArchive;
                            $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                            $zip->open($zip_file);

                            $xml_exist = false;
                            for ($i = 0; $i < $zip->numFiles; $i++) {
                                $stat = $zip->statIndex($i);
                                if (basename($stat['name']) == 'imsmanifest.xml') {
                                    $xml_exist = true;
                                }
                            }

                            if ($xml_exist == false) {
                                //delete zip folder
                                unlink($zippath);
                                return back()->with('error', 'zip file is not a valid scorm package');
                            }

                            $zip = new ZipArchive;
                            $zip_file = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $zippath;
                            if ($zip->open($zip_file) === TRUE) {
                                $unzip_path = public_path('scorm_zip') . DIRECTORY_SEPARATOR . $slug;
                                $zip->extractTo($unzip_path);
                                $zip->close();
                            }
                        }
                    }
                }
            }

            $module = new Module();
            $module->course_id = $course_id;
            $module->name = $request->input('name');
            $module->slug = $slug;
            $module->position = $request->input('position');
            $module->zippath = $scorm_zip;
            $module->save();

            if ($module) {

                if (is_object($course->scorm_type)) {
                    if ($course->scorm_type->slug == 'module') {
                        //add quiz record
                        $quiz = new Quiz();
                        $quiz->course_id = $course->id;
                        $quiz->module_id = $course->id;
                        $quiz->name = 'Module Quiz: ' . $course->name;
                        $quiz->save();
                    }
                }

                session(['success' => 'Module added']);
                return back();
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editModule(Request $request)
    {
        try {

            $module = Module::find($request->input('id'));

            $module->name = $request->input('name');
            $module->save();

            return back()->with('success', 'Module edited');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function topics(Request $request, $module_id)
    {
        try {
            $this->data['title'] = "Manage Module Topics";
            $this->data['company'] = $company = $request->tenant;

            $this->data['topics'] = Topic::where('module_id', $module_id)->paginate($this->page_count);
            $this->data['topic_page'] = 'yes';
            $this->data['module'] = $module = Module::find($module_id);
            $this->data['module_id'] = $module_id;

            if (isset($_POST) && !empty($_POST)) {
                $topic = new Topic();
                $topic->course_id = $module->course_id;
                $topic->module_id = $module->id;
                $topic->name = $request->input('name');
                $topic->slug = Str::slug($request->input('name'));
                $topic->position = $request->input('position');
                $topic->save();

                if ($topic) {
                    return back()->with('success', 'Topic added');
                }
            }

            return view('admin.course.course_topics')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editTopic(Request $request)
    {
        try {

            $topic = Topic::find($request->input('id'));
            $topic->name = $request->input('name');
            $topic->slug = Str::slug($request->input('name'));
            $topic->save();

            return back()->with('success', 'update successful');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function resources(Request $request, $topic_id)
    {
        try {
            $this->data['title'] = 'Manage Topic Assets';

            $this->data['resources'] = Resource::where('topic_id', $topic_id)
                ->has('category')
                ->paginate($this->page_count);
            $this->data['topic'] = $topic = Topic::find($topic_id);
            $this->data['topic_id'] = $topic_id;
            $this->data['module_id'] = $topic->module_id;
            $this->data['videotype'] = Videotype::all();
            $this->data['add_resource'] = 'yes';



            if (isset($_POST) && !empty($_POST)) {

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
                        $resource->content = 'images/' . $path;
                        $resource->save();
                    }
                }

                if ($request->hasFile('document_file')) {
                    if ($request->file('document_file')->isValid()) {
                        $path = $request->file('document_file')->store('');

                        $cat_id = Category::getId('text');

                        $category_id = is_null($cat_id) ? 0 : $cat_id;

                        $resource->category_id = $category_id;
                        $resource->content = 'images/' . $path;
                        $resource->save();
                    }
                }

                $video_content = $request->input('videotype_slug');

                if (!is_null($video_content)) {
                    $cat_id = Category::getId('video');
                    $videotype = Videotype::where('slug', $video_content)->first();

                    $category_id = is_int($cat_id) ? $cat_id : 0;
                    $videotype_id = is_object($videotype) ? $videotype->id : 0;

                    $resource->videotype_id = $videotype_id;
                    $resource->category_id = $category_id;
                    $resource->content = $request->input('content');
                    $resource->save();
                }

                if ($resource) {
                    session(['success' => 'Resource added to topic']);
                    return back();
                }
            }

            return view('admin.course.topics_resources')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function setPrimary(Request $request, $resource_id)
    {
        try {

            $resource = Resource::find($resource_id);

            $resource->primary = 1;
            $resource->save();


            //update other resources under topic to be primary null
            Resource::where('course_id', $resource->course_id)
                ->where('module_id', $resource->module_id)
                ->where('topic_id', $resource->topic_id)
                ->where('id', '!=', $resource->id)
                ->update(['primary' => null]);

            return back()->with('success', 'content set to primary');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    //LEARNING PATH
    public function addLearningPath(Request $request)
    {
        try {
            //            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $name = $request->input('name');
            $slug = Str::slug($name);
            $level_count = $request->input('level');
            $is_exist = Learning_path::where('slug', $slug)
                ->whereNull('company_id')
                ->first();

            if (is_object($is_exist)) {
                session(['error' => 'Learning path already exist!']);
                return back();
            }


            $path = new Learning_path();
            //            $path->company_id = $company->id;
            $path->name = $name;
            $path->slug = $slug;
            $path->level = $level_count;
            $path->save();

            $path->slug = $path->id . $slug;
            $path->save();

            if ($path) {
                //create learning_path_level
                for ($i = 0; $i < $level_count; $i++) {
                    $name = $i + 1;
                    $level = new Learning_path_level();
                    $level->learning_path_id = $path->id;
                    $level->name = $name;
                    $level->slug = "Level " . $name;
                    $level->save();
                }
                session(['success' => 'Learning Path created']);
            }

            return redirect('learningpath/setup/' . $path->id);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function editLearningPath(Request $request)
    {
        try {

            $path = Learning_path::find($request->input('id'));
            $path->name     = $request->input('name');
            $path->slug     = Str::slug($request->input('name'));
            //            $path->level    = $request->input('level');
            $path->save();

            return redirect('learningpath/setup/' . $path->id)->with('success', 'Learning Path edited');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathStaff(Request $request, $learning_path_id)
    {
        try {

            $this->data['title'] = 'Manage Learning Path Users';
            $this->data['learning_path_id'] = $learning_path_id;

            $this->data['staffs'] = User::where('role_id', Role::getId('staff'))
                ->orderBy('id', 'desc')
                ->get();

            $this->data['learning_staffs'] = Learning_path_staff::where('learning_path_id', $learning_path_id)
                ->with('user')
                ->paginate($this->page_count);


            return view('admin.course.learningpath_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function courseStaff(Request $request, $course_id)
    {
        try {

            $this->data['title'] = 'Manage Course Users';
            $this->data['course_id'] = $course_id;

            $this->data['staff'] = Course_user::where('course_id', $course_id)
                ->orderBy('id', 'desc')
                ->has('user')
                ->with('user')
                ->paginate($this->page_count);


            return view('admin.course.course_staff')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffCourseRaw(Request $request, $course_id)
    {
        try {
            //            dd($request->all());
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $user_id = $request->input('assign_course_to_staff_id');
            $is_exist = Course_user::where('user_id', $user_id)
                ->where('company_id', $company->id)
                ->where('course_id', $course_id)
                ->first();

            if (is_object($is_exist)) {
                return back()->with('error', 'Staff already attached to course!');
            }

            $staff = User::find($user_id);

            $course_user = new Course_user();
            $course_user->user_id = $user_id;
            $course_user->course_id = $course_id;
            $course_user->company_id = $company->id;
            $course_user->assigned_date = date('Y-m-d');
            $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
            $course_user->department_id = $staff->department_id;
            $course_user->save();

            return back()->with('success', 'Staff attached to course');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function assignStaffToLearningPath(Request $request, $learning_path_id)
    {
        try {

            //check if user is assigned
            //            $path_id = $request->input('learning_path_id');
            $user_id = $request->input('user_id');

            //            dd($request->all());
            $is_exist = Learning_path_staff::where('user_id', $user_id)
                ->where('learning_path_id', $learning_path_id)
                ->first();

            if (is_object($is_exist)) {
                session(['error' => 'Staff already attached to learning path!']);
                return back();
            }


            $group_staff = new Learning_path_staff();
            $group_staff->learning_path_id = $learning_path_id;
            $group_staff->user_id = $user_id;
            $group_staff->save();

            if ($group_staff) {
                //re-assign all courses assigned group to user
                session(['success' => 'Staff added to learning path']);
            } else {
                session(['error' => 'Unable to add staff to learning path!']);
            }

            return back();
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function setupLearningPath(Request $request, $learning_path_id)
    {
        try {

            $this->data['learning_path'] = $path = Learning_path::find($learning_path_id);
            $this->data['learning_path_level'] = $path->levels;
            $this->data['learning_courses'] =
                Learning_path_course::where('learning_path_id', $learning_path_id)
                ->has('learningPath')
                ->has('learningPathLevel')
                ->has('course')
                ->get();

            if ($this->data['learning_path_level']->count() == 0) {
                session(['error' => 'Learning path has no levels attached!']);
                return redirect('courses');
            }

            $this->data['courses'] = Course::whereNull('company_id')->get();

            if (isset($_POST) && !empty($_POST)) {

                $courses = $request->input('course_ids');
                $level_id = $request->input('level_id');

                if (is_array($courses)) {
                    foreach ($courses as $course_id) {
                        //check if course exist in path
                        $is_exist = Learning_path_course::where('course_id', $course_id)
                            ->where('learning_path_level_id', $level_id)->first();

                        if (!is_object($is_exist)) {
                            $level_course = new Learning_path_course();
                            $level_course->course_id = $course_id;
                            $level_course->learning_path_level_id = $level_id;
                            $level_course->learning_path_id = $learning_path_id;
                            $level_course->save();
                        }
                    }

                    session(['success' => 'Course assigned to level']);
                    return back();
                } else {
                    session(['error' => 'No course to assign']);
                    return back();
                }
            }

            return view('admin.course.setup_learningpath')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathLevels(Request $request, $learning_path_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Learning Path Levels';
            $this->data['learning_path'] = Learning_path::find($learning_path_id);

            if (count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['learning_path_level'] = Learning_path_level::where('learning_path_id', $learning_path_id)
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->get();
            } else {
                //                $this->data['learning_path_level'] = $this->data['learning_path']->levels;
                $this->data['learning_path_level'] = Learning_path_level::where('learning_path_id', $learning_path_id)
                    ->get();
            }

            //            if(count($this->data['learning_path_level']) == 0){
            //                session(['error'=>'Learning path has no levels attached!']);
            //                return redirect('courses');
            //            }

            return view('admin.course.learningpath_levels')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function learningPathCourses(Request $request, $learning_path_level_id)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['title'] = 'Manage Learning Path Level Courses';
            $this->data['learning_path_level'] = Learning_path_level::find($learning_path_level_id);
            $this->data['learning_path_id'] = $this->data['learning_path_level']->learning_path_id;

            if (!is_object($this->data['learning_path_level'])) {
                session(['error' => 'Learning path has no levels attached!']);
                return redirect('courses');
            }

            $this->data['courses'] = Learning_path_course::where('learning_path_level_id', $learning_path_level_id)
                ->has('learningPath')
                ->has('learningPathLevel')
                ->has('course')
                ->paginate($this->page_count);


            return view('admin.course.learningpath_courses')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
