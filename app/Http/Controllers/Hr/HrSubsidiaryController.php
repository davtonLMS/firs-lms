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

class HrSubsidiaryController extends Controller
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
    public function subsidiary(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_page'] = 'yes';
            $this->data['pagename'] = 'subsidiary';

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['subsidiary'] = Subsidiary::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);

            } else {
                $this->data['subsidiary'] = Subsidiary::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);
            }



            if(isset($_POST) && !empty($_POST)){

                $slug = Str::slug($request->input('name'));

                $is_exist = Subsidiary::where('slug', $slug)
                    ->where('company_id',$company->id)
                    ->first();

                if(!is_object($is_exist)){
                    $department = new Subsidiary();
                    $department->company_id = $company->id;
                    $department->name = $request->input('name');
                    $department->slug = $slug;
                    $department->save();

                    if($department){
                        session(['success'=>'Subsidiary created!']);
                        return redirect('hr/subsidiary');
                    }
                } else {
                    session(['error'=>'Subsidiary already exists!']);
                    return redirect('hr/subsidiary');
                }


            }

            $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                ->has('course')
                ->has('company')
                ->get();

            return view('hr.staff.hr_subsidiary')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function saveSubsidiary(Request $request)
    {
        try {
            $company = $request->tenant;

            $slug = Str::slug($request->input('name'));

            $is_exist = Subsidiary::where('slug', $slug)
                ->where('company_id',$company->id)
                ->first();

            if(!is_object($is_exist)){
                $department = new Subsidiary();
                $department->company_id = $company->id;
                $department->name = $request->input('name');
                $department->slug = $slug;
                $department->save();

                if($department){
                    session(['success'=>'Subsidiary created!']);
                }
            } else {
                session(['error'=>'Subsidiary already exists!']);
            }

            return redirect('hr/subsidiary');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editSubsidiary(Request $request)
    {
        try {

            $department = Subsidiary::find($request->input('id'));
            $department->name = $request->input('name');
            $department->slug = Str::slug($request->input('name'));
            $department->save();

            return redirect('hr/subsidiary')->with('success','Subsidiary edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function subsidiaryStaff(Request $request, $subsidiary_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['subsidiary_id'] = $subsidiary_id;

            $this->data['staff'] = User::where('company_id', $company->id)
                ->where('subsidiary_id',$subsidiary_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->where(function($query) {
                    $query->where('subsidiary_id',NULL)
                        ->orWhere('subsidiary_id',0);
                })
                ->orderBy('id','desc')
                ->get();


            if(isset($_POST) && !empty($_POST))
            {
                $user_ids = $request->input('user_id');

                foreach ($user_ids as $user_id){
                    $user = User::find($user_id);
                    $user->subsidiary_id = $subsidiary_id;
                    $user->save();
                }


                if(count($user_ids) > 0)
                {
                    //assign department courses to staff
//                    AssignDepartmentCoursesToStaff::dispatch($user);

                    session(['success'=>'Staff added to subsidiary!']);
                    return back();
                }
            }


            return view('hr.staff.hr_subsidiary_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function removeSubsidiaryStaff(Request $request, $user_id)
    {
        try {

            $user = User::find($user_id);
            $user->subsidiary_id = 0;
            $user->save();

//            DisableAssignedUserDepartmentCourses::dispatch($user);

            session(['success'=>'Staff has been removed from the subsidiary']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function deleteSubsidiary(Request $request, $subsidiary_id)
    {
        try {

            User::where('subsidiary_id',$subsidiary_id)->update(['subsidiary_id'=>0]);

            $department = Subsidiary::find($subsidiary_id);
            $department->delete();

            //run background jobs to remove courses attached
//            DeleteDepartmentCourses::dispatch($department);

            session(['success'=>'Subsidiary deleted successfully!']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
