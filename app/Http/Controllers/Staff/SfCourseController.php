<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Jobs\SendEmail;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SfCourseController extends Controller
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

            return view('staff.course.staff_course')->with($this->data);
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

    public function library(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;
            $this->data['title'] = 'Course Library';

            $user_id = Auth::id();

            $this->data['courses'] = Course_company::where('company_id',$company->id)
                ->has('course')
                ->has('company')
                ->groupBy('course_id')
                ->paginate($this->page_count);


            //get courses already mapped to user
            $course_user = Course_user::where('user_id',$user_id)
                ->get()
                ->pluck('course_id')
                ->toArray();

            //get courses already mapped to user
            $course_request = Course_request::where('user_id',$user_id)
                ->get()
                ->pluck('course_id')
                ->toArray();

            $this->data['course_pool'] = array_merge($course_user, $course_request);


//            dd($this->data['course_pool']);


            return view('staff.course.library')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function requestCourse(Request $request, $domain, $course_id)
    {
        try {

            $company = $request->tenant;
            $user_id = Auth::id();

            $course = Course::find($course_id);
            $userName = Auth::user()->firstname.' '.Auth::user()->lastname;
            $email = $company->email;

            $course_request = new Course_request();
            $course_request->course_id = $course_id;
            $course_request->user_id = $user_id;
            $course_request->company_id = $company->id;
            $course_request->save();

            if($course_request)
            {
                //send mail to company
                $msg = Emailcontent::getContent('course-request');
                $msg = str_replace('{{courseName}}', $course->name, $msg);
                $msg = str_replace('{{userName}}', $userName, $msg);
                $msg = str_replace('{{requestDate}}', date('Y-m-d'), $msg);

                $mail = new Mail;
                $mail->subject = 'Course Request';
                $mail->to = $email;
                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);


                session(['success'=>'Request sent to Company Admin']);
                return back();
            }


        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
