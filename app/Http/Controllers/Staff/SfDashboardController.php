<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Models\Course_assignment_type;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Email_notification;
use App\Models\Email_notification_user;
use App\Models\Gender;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SfDashboardController extends Controller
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
        $this->data['pagename'] = 'dashboard';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {

            $user_id = Auth::id();

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'dashboard';
            $self_enrolled_id = Course_assignment_type::getId('self-enrollment');

            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',Role::getId('hr'))->count();
            $this->data['course_count'] = Course_user::where('company_id',$company->id)->count();

            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)
                ->where('course_assignment_type_id','!=',$self_enrolled_id)
//                ->where('status_id','!=',Status::getId('inactive'))
                ->where('status_id','!=',Status::getId('uncompleted'))
                ->where('status_id','!=',Status::getId('completed'))
                ->has('course')
                ->count();


            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
                ->has('course')
                ->where('status_id',Status::getId('completed'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
                ->has('course')
                ->where('status_id',Status::getId('uncompleted'))
                ->count();


            $this->data['requested_course'] = Course_request::where('user_id',$user_id)
                ->has('course')
                ->count();


            $inprogress_status_id = Status::getId('in-progress');
            $this->data['course_in_progress'] = Course_user::where('user_id',$user_id)
                ->where('status_id',$inprogress_status_id)
                ->with('course')
                ->orderBy('id','desc')
                ->whereNull('visible')
                ->count();



            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('staff.dashboard.staff_dashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function dashview(Request $request)
    {
        try {

            $user_id = Auth::id();

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'dashboard';
            $self_enrolled_id = Course_assignment_type::getId('self-enrollment');

//            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',Role::getId('hr'))->count();
//            $this->data['course_count'] = Course_user::where('company_id',$company->id)->count();
//
//            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)
//                ->where('course_assignment_type_id','!=',$self_enrolled_id)
////                ->where('status_id','!=',Status::getId('inactive'))
//                ->where('status_id','!=',Status::getId('uncompleted'))
//                ->where('status_id','!=',Status::getId('completed'))
//                ->has('course')
//                ->count();
//
//
//            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
//                ->has('course')
//                ->where('status_id',Status::getId('completed'))
//                ->count();
//
//
//            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
//                ->has('course')
//                ->where('status_id',Status::getId('uncompleted'))
//                ->count();
//
//
//            $this->data['requested_course'] = Course_request::where('user_id',$user_id)
//                ->has('course')
//                ->count();


            $inprogress_status_id = Status::getId('in-progress');
            $this->data['course_in_progress'] = Course_user::where('user_id',$user_id)
                ->where('status_id',$inprogress_status_id)
                ->with('course')
                ->orderBy('id','desc')
                ->whereNull('visible')
                ->get();



//            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('home.index')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function setting(Request $request)
    {
        try {

            $user_id = Auth::id();

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'setting';

            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',Role::getId('hr'))->count();
            $this->data['course_count'] = Course_user::where('company_id',$company->id)->count();
            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)->count();
            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('staff.dashboard.staff_setting')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function profile(Request $request)
    {
        try {

            $this->data['user'] = $user = User::find(Auth::id());
            $this->data['pagename'] = 'setting';

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;

            $this->data['gender'] = Gender::all();

            if(is_file(public_path($user->image))){
                $this->data['image'] = asset($user->image);
            } else {
                $this->data['image'] = asset('staff/img/upload.png');
            }

            $this->data['status'] = '';
            $this->data['department'] = '';
            if(is_object($user->status)){
                $this->data['status'] = $user->status->name;
            }

            if(is_object($user->department)){
                $this->data['department'] = $user->department->name;
            }


            if(isset($_POST) && !empty($_POST)){


                $user->firstname = $request->input('firstname');
                $user->lastname = $request->input('lastname');
                $user->email = $request->input('email');
                $user->phone = $request->input('phone');
                $user->gender_id = $request->input('gender_id');



                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $user->image = 'images/'.$path;
                    }
                }

                $user->save();

                if($user){
                    return redirect('sf/profile')->with('success','Profile updated successfully!');
                }

            }


            $this->data['assigned_course'] = Course_user::where('user_id',$user->id)->count();

            return view('staff.dashboard.staff_profile')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function emailnotification(Request $request)
    {
        $this->data['title'] = 'Email Notifications';

        $this->data['company'] = $company = $request->tenant;
        $this->data['pagename'] = 'setting';

        $this->data['emails'] = Email_notification::all();
        $em_toArray = Email_notification::get()->pluck('id')->toArray();
        $this->data['user_emails'] = Email_notification_user::where('user_id',Auth::id())->get()->pluck('email_notification_id')->toArray();

        if(isset($_POST) && !empty($_POST))
        {

            //delete the existing records
            Email_notification_user::where('user_id',Auth::id())->delete();

            $email_notification_ids = $request->input('email_notification_ids');

            //get array difference
            $array_diff= array_diff($em_toArray, $email_notification_ids);

            foreach ($array_diff as $id)
            {
                    //save to db
                    $email_notification_user = new Email_notification_user();
                    $email_notification_user->user_id = Auth::id();
                    $email_notification_user->email_notification_id = $id;
                    $email_notification_user->save();
            }

            return redirect('sf/emailnotification')->with('success','email settings saved');

        }

        return view('staff.dashboard.email_notification')->with($this->data);
    }

}
