<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\DisableAssignedGroupCourses;
use App\Jobs\EnableAssignedGroupCourses;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course_company;
use App\Models\Course_group;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LearningGroupController extends Controller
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
        $this->data['t'] = setRow($this->page_count);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function addLearningGroup(Request $request)
    {
        try {

            $group_name = $request->input('group_name');
            $company_id = $request->input('company_id');
            $slug = Str::slug($group_name);

            $is_exist = Group::where('slug', $slug)
                ->where('company_id',$company_id)
                ->first();

            if(!is_object($is_exist)){
                $group = new Group();
                $group->company_id = $company_id;
                $group->name = $group_name;
                $group->slug = $slug;
                $group->save();

                if($group){
                    session(['success'=>'Learning Group Created!']);
                    return redirect('staffs');
                }
            } else {
                session(['error'=>'Learning Group already exists!']);
                return redirect('staffs');
            }

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editLearningGroup(Request $request)
    {
        try {

            $group_name = $request->input('group_name');
            $group_id = $request->input('group_id');
            $slug = Str::slug($group_name);

                $group = Group::find($group_id);
                $group->name = $group_name;
                $group->slug = $slug;
                $group->save();

                if($group){
                    session(['success'=>'Learning Group edited!']);
                    return back();
                }
//            } else {
//                session(['error'=>'Learning Group already exists!']);
//                return redirect('staffs');
//            }

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupReport(Request $request, $group_id)
    {
        try {
            $group = Group::where('id',$group_id)->has('company')->first();

            if(!is_object($group))
            {
                session(['error'=>'Group does not exist']);
                return back();
            }

            $this->data['company'] = $company = $group->company;

            $this->data['reportpage'] = 'yes';

            return view('admin.report.group_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupStaff(Request $request, $group_id)
    {
        try {
            $group = Group::where('id',$group_id)->has('company')->first();

            if(!is_object($group))
            {
                session(['error'=>'Group does not exist']);
                return back();
            }

            $this->data['company'] = $company = $group->company;

            $this->data['allstaff'] = User::where('company_id', $company->id)
                ->where('role_id',Role::getId('staff'))
                ->get();

            $this->data['staff'] = Group_staff::where('group_id', $group_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            //add staff to group
            if(isset($_POST) && !empty($_POST)){
                $user_id = $request->input('user_id');
                $is_exist = Group_staff::where('group_id',$group_id)->where('user_id',$user_id)->first();

                if(!is_object($is_exist))
                {
                    $groupStaff = new Group_staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $user_id;
                    $groupStaff->save();

                    if($groupStaff){
                        session(['success'=>'Staff added to group']);
                        return back();
                    }
                }
            }


            return view('admin.staff.group_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function disableGroup(Request $request, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if(is_object($group)){
                $group->status_id = Status::getId('inactive');
                $group->save();

                DisableAssignedGroupCourses::dispatch($group);

                session(['success'=>'Group disabled!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function enableGroup(Request $request, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if(is_object($group)){
                $group->status_id = Status::getId('active');
                $group->save();

                EnableAssignedGroupCourses::dispatch($group);
                session(['success'=>'Group Activated successfully!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function assignCourseToGroupRaw(Request $request)
    {
        try {

            $course_id = $request->input('course_id');
            $group_id = $request->input('assign_course_to_staff_group_id');

            $group = Group::where('id',$group_id)->has('company')->first();
            $company = $group->company;
            if(!is_object($group))
            {
                return back()->with('error','group record invalid');
            }

            $is_exist = Course_group::where('group_id',$group_id)
                ->where('course_id',$course_id)
                ->first();

            if(!is_object($is_exist))
            {
                $course_group = new Course_group();
                $course_group->company_id = $company->id;
                $course_group->group_id = $group_id;
                $course_group->course_id = $course_id;
                $course_group->save();

                if($course_group){
                    session(['success'=>'Course assigned to group!']);
                } else {
                    session(['error'=>'Unable to assign course!']);
                }

            } else {
                session(['error'=>'Course assigned already!']);
            }

            return back();

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }



}
