<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\CompanyStaff;
use App\Models\Department;
use App\Models\Group;
use App\Models\Group_Staff;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HrStaffController extends Controller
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
    public function index(Request $request)
    {
        try {
            $company = $request->tenant;

            $this->data['staffs'] = CompanyStaff::has('user')
                ->where('company_id',$company->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            $this->data['course'] = CompanyStaff::has('user')
                ->where('company_id',$company->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['groups'] = Group::where('company_id',$company->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            if(isset($_POST) && !empty($_POST)){

                $slug = Str::slug($request->input('group_name'));

                $is_exist = Group::where('slug', $slug)
                    ->where('company_id',$company->id)
                    ->first();

                if(!is_object($is_exist)){
                    $group = new Group();
                    $group->company_id = $company->id;
                    $group->name = $request->input('group_name');
                    $group->slug = $slug;
                    $group->save();

                    if($group){
                        session(['success'=>'Learning Group Created!']);
                        return redirect('hr/staff');
                    }
                } else {
                    session(['error'=>'Learning Group already exists!']);
                    return redirect('hr/staff');
                }


            }

            return view('hr.staff.hrstaff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function department(Request $request)
    {
        try {
            $company = $request->tenant;

            $this->data['department'] = Department::where('company_id', $company->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            if(isset($_POST) && !empty($_POST)){

                $slug = Str::slug($request->input('name'));

                $is_exist = Department::where('slug', $slug)
                    ->where('company_id',$company->id)
                    ->first();

                if(!is_object($is_exist)){
                    $department = new Department();
                    $department->company_id = $company->id;
                    $department->name = $request->input('name');
                    $department->slug = $slug;
                    $department->save();

                    if($department){
                        session(['success'=>'Department created!']);
                        return redirect('hr/department');
                    }
                } else {
                    session(['error'=>'Department already exists!']);
                    return redirect('hr/department');
                }


            }

            return view('hr.staff.hr_department')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function departmentStaff(Request $request, $department_id)
    {
        try {
            $company = $request->tenant;

            $this->data['staff'] = CompanyStaff::where('company_id', $company->id)
                ->where('department_id',$department_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            return view('hr.staff.hr_department_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupStaff(Request $request, $group_id)
    {
        try {
            $company = $request->tenant;

            $this->data['allstaff'] = CompanyStaff::where('company_id', $company->id)->has('user')->get();
            $this->data['staff'] = Group_Staff::where('group_id', $group_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            //add staff to group
            if(isset($_POST) && !empty($_POST)){
                $user_id = $request->input('user_id');
                $is_exist = Group_Staff::where('group_id',$group_id)->where('user_id',$user_id)->first();

                if(!is_object($is_exist))
                {
                    $groupStaff = new Group_Staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $user_id;
                    $groupStaff->save();

                    if($groupStaff){
                        session(['success'=>'Staff added to group']);
                        return back();
                    }
                }
            }


            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function assignCourseToGroup(Request $request, $group_id)
    {
        try {
            $company = $request->tenant;

            $this->data['allstaff'] = CompanyStaff::where('company_id', $company->id)->has('user')->get();
            $this->data['staff'] = Group_Staff::where('group_id', $group_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            //add staff to group
            if(isset($_POST) && !empty($_POST)){
                $user_id = $request->input('user_id');
                $is_exist = Group_Staff::where('group_id',$group_id)->where('user_id',$user_id)->first();

                if(!is_object($is_exist))
                {
                    $groupStaff = new Group_Staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $user_id;
                    $groupStaff->save();

                    if($groupStaff){
                        session(['success'=>'Staff added to group']);
                        return back();
                    }
                }
            }


            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function certificate(Request $request)
    {
        try {
            $company = $request->tenant;

            return view('hr.dashboard.hrdashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
