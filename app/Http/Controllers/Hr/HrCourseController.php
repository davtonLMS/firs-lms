<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\LearningPath;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HrCourseController extends Controller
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
            $company = $request->tenant;

            $this->data['courses'] = Course_company::where('company_id',$company->id)->paginate($this->page_count);
            $this->data['learning_paths'] = LearningPath::where('company_id',$company->id)->paginate($this->page_count);
            $this->data['categories'] = Category::where('company_id',$company->id)->paginate($this->page_count);

            return view('hr.course.hr_course')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function staff(Request $request, $user_id)
    {
        try {
            $company = $request->tenant;

            $this->data['course_staff'] = 'yes';

            return view('hr.course.hr_course_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function add(Request $request, $user_id)
    {
        try {
            $company = $request->tenant;

            $this->data['add_course'] = 'yes';

            $this->data['category'] = Category::where('group','course')
                ->where('company_id',$company->id)
                ->get();

            if(isset($_POST) && !empty($_POST))
            {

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

            return view('hr.course.hr_course_add')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function addCategory(Request $request)
    {
        try
        {
            $company = $request->tenant;

            $category = new Category();
            $category->company_id = $company->id;
            $category->name = $request->input('category');
            $category->slug = Str::slug($request->input('category'));
            $category->group = 'course';
            $category->save();

            if($category){
                session(['success'=>'Category saved!']);
                return back();
            }
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
