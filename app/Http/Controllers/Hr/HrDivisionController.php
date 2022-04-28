<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Import\ExcelImport;

use App\Jobs\AssignDepartmentCoursesToStaff;
use App\Jobs\DeleteDepartmentCourses;
use App\Jobs\DisableAssignedGroupCourses;
use App\Jobs\DisableAssignedUserDepartmentCourses;
use App\Jobs\EnableAssignedGroupCourses;
use App\Jobs\SendEmail;

//use App\Models\Company_staff;
use App\Models\Company;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_group;
use App\Models\Department;
use App\Models\Division;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subsidiary;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HrDivisionController extends Controller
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
        $this->data['pagename'] = 'staff';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws PageException
     */
    public function division(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
//            $this->data['subsidiary'] = Subsidiary::where('company_id', $company->id)->get();
            $this->data['department_page'] = 'yes';
            $this->data['pagename'] = 'division';

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['division'] = Division::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);

            } else {
                $this->data['division'] = Division::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);
            }



            if(isset($_POST) && !empty($_POST)){

                $slug = Str::slug($request->input('name'));

                $is_exist = Division::where('slug', $slug)
                    ->where('company_id',$company->id)
                    ->first();

                if(!is_object($is_exist)){
                    $department = new Division();
//                    $department->subsidiary_id = $request->input('subsidiary_id');
                    $department->company_id = $company->id;
                    $department->name = $request->input('name');
                    $department->slug = $slug;
                    $department->save();

                    if($department){
                        session(['success'=>'Division created!']);
                        return redirect('hr/division');
                    }
                } else {
                    session(['error'=>'Division already exists!']);
                    return redirect('hr/division');
                }


            }

            $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                ->has('course')
                ->has('company')
                ->get();

            return view('hr.staff.hr_division')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function saveDivision(Request $request)
    {
        try {
            $company = $request->tenant;

            $slug = Str::slug($request->input('name'));

            $is_exist = Division::where('slug', $slug)
                ->where('company_id',$company->id)
                ->first();

            if(!is_object($is_exist)){
                $department = new Division();
                $department->company_id = $company->id;
                $department->subsidiary_id = $request->input('subsidiary_id');
                $department->name = $request->input('name');
                $department->slug = $slug;
                $department->save();

                if($department){
                    session(['success'=>'Division created!']);
                }
            } else {
                session(['error'=>'Division already exists!']);
            }

            return redirect('hr/division');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editDivision(Request $request)
    {
        try {

            $department = Division::find($request->input('id'));
            $department->name = $request->input('name');
            $department->slug = Str::slug($request->input('name'));
            $department->save();

            return redirect('hr/division')->with('success','Division edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function divisionStaff(Request $request, $division_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['division_id'] = $division_id;

            $this->data['staff'] = User::where('company_id', $company->id)
                ->where('division_id',$division_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where(function($query) {
                    $query->where('division_id',NULL)
                        ->orWhere('division_id',0);
                })
                ->orderBy('id','desc')
                ->get();


            if(isset($_POST) && !empty($_POST))
            {
                $user_ids = $request->input('user_id');

                foreach ($user_ids as $user_id){
                    $user = User::find($user_id);
                    $user->division_id = $division_id;
                    $user->save();
                }

                if(count($user_ids) > 0)
                {
                    session(['success'=>'Staff added to division!']);
                    return back();
                }
            }


            return view('hr.staff.hr_division_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function removeDivisionStaff(Request $request, $user_id)
    {
        try {

            $user = User::find($user_id);
            $user->division_id = 0;
            $user->save();

//            DisableAssignedUserDepartmentCourses::dispatch($user);

            session(['success'=>'Staff has been removed from the division']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function deleteDivision(Request $request, $division_id)
    {
        try {

            User::where('division_id',$division_id)->update(['division_id'=>0]);

            $department = Division::find($division_id);
            $department->delete();

            //run background jobs to remove courses attached
//            DeleteDepartmentCourses::dispatch($department);

            session(['success'=>'Division deleted successfully!']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
