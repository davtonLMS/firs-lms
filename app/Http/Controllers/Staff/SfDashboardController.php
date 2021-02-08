<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Models\Course_assignment_type;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Department;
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

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $self_enrolled_id = Course_assignment_type::getId('self-enrollment');

            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',Role::getId('hr'))->count();
            $this->data['course_count'] = Course_user::where('company_id',$company->id)->count();

            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)
                ->where('course_assignment_type_id','!=',$self_enrolled_id)
                ->with('course')
                ->count();


            $this->data['completed_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->where('status_id',Status::getId('complete'))
                ->count();


            $this->data['incomplete_courses'] = Course_user::where('user_id',$user_id)
                ->with('course')
                ->where('status_id',Status::getId('incomplete'))
                ->count();


            $this->data['requested_course'] = Course_request::where('user_id',$user_id)
                ->with('course')
                ->count();

            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('staff.dashboard.staff_dashboard')->with($this->data);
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

}
