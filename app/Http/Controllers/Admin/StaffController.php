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

class StaffController extends Controller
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
        $this->data['pagename'] = 'staffs';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Staffs';

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];


                $this->data['staffs'] = User::orderBy('id','desc')
                    ->where('role_id',Role::getId('staff'))
                    ->has('company')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);

                $this->data['company'] = Company::orderBy('id','desc')
                    ->where('status_id',Status::getId('active'))
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->get();

                $this->data['groups'] = Group::orderBy('id','desc')
                    ->has('company')
                    ->has('status')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);

            } else {


                $this->data['staffs'] = User::orderBy('id','desc')
                    ->where('role_id',Role::getId('staff'))
                    ->has('company')
                    ->paginate($this->page_count);

                $this->data['company'] = Company::orderBy('id','desc')
                    ->where('status_id',Status::getId('active'))
                    ->get();

                $this->data['groups'] = Group::orderBy('id','desc')
                    ->has('company')
                    ->has('status')
                    ->paginate($this->page_count);

            }


            $this->data['staffpage'] = 'yes';


            return view('admin.staff.staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function editStaff(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'firstname' => 'required',
                'lastname' => 'required',
                'gender_id' => 'required',
                'department_id' => 'required',
                'user_id' => 'required|exists:users,id',
            ]);
            if ($validator->fails()) {

                $errorString = implode(" | ",$validator->messages()->all());
                session(['error'=>$errorString]);
                return back();
            }


//            $this->data['company'] = $company = $request->tenant;

            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id') ?? '';
            $staff_id = $request->input('staff_id') ?? '';
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level') ?? '';

            //check if email exists in database
            $user = User::where('email',$email)->first();

//            if(is_object($user_exist)){
//                session(['error'=>'email exists, please use another!']);
//                return back();
//            } else {
                //check if phone exists in database
                $phone_exist = User::where('phone',$staff_phone)
                    ->where('id','!=', $user->id)
                    ->first();

                if(is_object($phone_exist))
                {
                    session(['error'=>'phone number exists, please use another!']);
                    return back();
                }

                $user->department_id = $department_id;
                $user->firstname = $firstname;
                $user->lastname = $lastname;
                $user->email = $email;
                $user->gender_id = $gender_id;
                $user->phone = $staff_phone;
                $user->staffid = $staff_id;
                $user->stafflevel = $staff_level;
                $user->save();


                //send email
//                $mail = new Mail;
//                $mail->subject = 'Welcome to '.getConfig('app.name');
//                $mail->to = $email;
//                $user_name =  $user->firstname.' '.$user->lastname;
//
//                $url = 'http://' . $domain . '.' .config('app.domain');
//
//                $msg = Emailcontent::getContent('welcome-staff');
//                $msg = str_replace('{{name}}', $user_name, $msg);
//                $msg = str_replace('{{url}}', $url, $msg);
//                $msg = str_replace('{{email}}', $email, $msg);
//                if(is_object($user_exist)){
//                    $msg = str_replace('{{password}}', "Use your existing password", $msg);
//                } else {
//                    $msg = str_replace('{{password}}', $password, $msg);
//                }
//                $mail->content = $msg;
//                $mail->save();
//
//                SendEmail::dispatch($mail);

                session(['success'=>'Staff saved!']);
//            }


            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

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



    public function disableStaff(Request $request, $user_id)
    {
        try {
//            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $user = User::find($user_id);
            $company = $user->company;

            if(is_object($user)){
                $user->status_id = Status::getId('inactive');
                $user->save();
                session(['success'=>'Staff disabled!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function enableStaff(Request $request, $user_id)
    {
        try {

            //check if user is assigned
            $user = User::find($user_id);

            if(is_object($user)){
                $user->status_id = Status::getId('active');
                $user->save();
                session(['success'=>'Staff Activated successfully!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function leaderboard(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Reports';

            return view('admin.company.c_leaderboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function staff(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Staffs';

            return view('admin.company.c_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function department(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Reports';

            return view('admin.company.c_department')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function courses(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Courses';

            return view('admin.company.c_courses')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


    public function groupReport(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            return view('hr.report.hr_group_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupStaff(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['allstaff'] = User::where('company_id', $company->id)->get();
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


            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function disableGroup(Request $request, $domain, $group_id)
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

    public function enableGroup(Request $request, $domain, $group_id)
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


}
