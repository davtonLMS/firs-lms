<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Models\Course_assignment_type;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Role;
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

            $user_id = Auth::id();

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;

            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',Role::getId('hr'))->count();
            $this->data['course_count'] = Course_user::where('company_id',$company->id)->count();
            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)->count();
            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('staff.dashboard.staff_profile')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
