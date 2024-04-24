<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;

use App\Jobs\AssignCoursesToDepartment;
use App\Jobs\AssignCoursesToDivision;
use App\Jobs\AssignCoursesToSubsidiary;
use App\Jobs\AssignCourseToGroup;
use App\Jobs\AssignDepartmentCoursesToStaff;
use App\Jobs\AssignStaffsToGroup;
use App\Jobs\DeleteDepartmentCourses;
use App\Jobs\DisableAssignedGroupCourses;
use App\Jobs\DisableAssignedUserDepartmentCourses;
use App\Jobs\EnableAssignedGroupCourses;
use App\Jobs\OnboardStaffsToGroup;
use App\Jobs\SendEmail;

use App\Models\Course_company;
use App\Models\Course_department;
use App\Models\Course_division;
use App\Models\Course_group;
use App\Models\Course_subsidiary;
use App\Models\Department;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Group_staff_job;
use App\Models\Mail;
use App\Models\Onboardgroup;
use App\Models\Pushmsg;
use App\Models\Role;
use App\Models\Status;
use App\Models\UploadStaff;
use App\ThirdParty\Goservice;
use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HrPushController extends Controller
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
     * @param Request $request
     * @return Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['company_id'] = $company->id;

            $this->data['list'] = Pushmsg::where('company_id',$company->id)
                ->orderBy('id','desc')->paginate(30);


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
                    $group->status_id = Status::getId('active');
                    $group->save();

                    if($group){
                        session(['active_tab'=>'group']);
                        return redirect('hr/staff')->with('success','Learning Group Created!');
                    }
                } else {
                    session(['active_tab'=>'group']);
                    return redirect('hr/staff')->with('error','Learning Group already exists!');
                }
            }


            return view('hr.pushmsg.pushmsglist')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function add(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'firstname' => 'required',
                'lastname' => 'required',
                'gender_id' => 'required',
                'department_id' => 'required',
            ]);
            if ($validator->fails()) {

                $errorString = implode(" | ",$validator->messages()->all());
                session(['error'=>$errorString]);
                return back();
            }


            $this->data['company'] = $company = $request->tenant;

            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id') ?? '';
            $staff_id = $request->input('staff_id') ?? '';
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level') ?? '';
            $active_status_id = Status::getId('active');

            //check if email exists in database
            $user_exist = User::where('email',$email)->first();

            if(is_object($user_exist)){
                session(['error'=>'email exists, please use another!']);
                return back();
            } else {
                //check if phone exists in database
                if($staff_phone == "") {
                    $staff_phone = uniqid();
                }
                $phone_exist = User::where('phone',$staff_phone)->first();

                if(is_object($phone_exist))
                {
                    session(['error'=>'phone number exists, please use another!']);
                    return back();
                }

                $password = uniqid();
                $user = new User();
                $user->company_id = $company->id;
                $user->department_id = $department_id;
                $user->firstname = $firstname;
                $user->lastname = $lastname;
                $user->email = $email;
                $user->gender_id = $gender_id;
                $user->phone = is_null($staff_phone) ? '' : $staff_phone;
                $user->staffid = $staff_id;
                $user->stafflevel = $staff_level;
                $user->role_id = Role::getId('staff');
                $user->email_verified_at = date('Y-m-d');
                $user->status_id = $active_status_id;
                $user->password = Hash::make($password);
                $user->save();


                //send email
                $mail = new Mail;
                $mail->subject = 'Welcome to '.getConfig('app.name');
                $mail->to = $email;
                $mail->company_id = $company->id;
                $user_name =  $user->firstname.' '.$user->lastname;

                $url = 'https://' . $company->domain . '.' .config('app.domain');
                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->domain == "providusacademy") {
                    $url = 'https://lms.providusbank.com';
                    $loginUrl = 'https://lms.providusbank.com/login';
                }


                $msg = Emailcontent::getContent('welcome-staff');
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{url}}', $url, $msg);
                $msg = str_replace('{{company}}', $company->name, $msg);
                $msg = str_replace('{{email}}', $email, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);
                if(is_object($user_exist)){
                    $msg = str_replace('{{password}}', "Use your existing password", $msg);
                } else {
                    $msg = str_replace('{{password}}', $password, $msg);
                }
                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);

                session(['success'=>'Staff added!']);
            }


            return back();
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
                'staff_phone' => 'required',
                'gender_id' => 'required',
                'department_id' => 'required',
                'user_id' => 'required|integer|exists:users,id',
            ]);
            if ($validator->fails()) {
                return back()->with('error',implode(" | ",$validator->messages()->all()));
            }


            $company = $request->tenant;

            $user = User::find($request->input('user_id'));

            $changeEmail = false;

            if($user->email != $request->input('email')){
                $changeEmail = true;
            }

            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id') ?? '';
            $staff_id = $request->input('staff_id') ?? '';
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level') ?? '';

            $phone_exist = User::where('phone',$staff_phone)->where('id','!=',$user->id)->first();

            if(is_object($phone_exist))
            {
                return redirect('hr/staff')->with('error','phone number exists, please use another!');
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

            if($changeEmail == true){

                //send email
                $mail = new Mail;
                $mail->subject = 'Update Profile';
                $mail->to = $email;
                $mail->company_id = $company->id;


                $content = 'Hello '.$user->firstname.' '.$user->lastname.',<br><br>';
                $content .= "Your profile has just been updated on " . config('app.name') . ", See details below...<br><br>";
//                $content .= 'Portal: <b>{{url}}</b><br>';
                $content .= 'Username: <b>'.$email.'</b><br>';

                $mail->content = $content;
                $mail->save();
                SendEmail::dispatch($mail);
            }

            return redirect('hr/staff')->with('success','Staff record edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function department(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_page'] = 'yes';
            $this->data['pagename'] = 'department';

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['department'] = Department::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);

            } else {
                $this->data['department'] = Department::where('company_id', $company->id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);
            }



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

            $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                ->has('course')
                ->has('company')
                ->get();

            return view('hr.staff.hr_department')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function saveDepartment(Request $request)
    {
        try {
            $company = $request->tenant;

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
                }
            } else {
                session(['error'=>'Department already exists!']);
            }

            return redirect('hr/department');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editDepartment(Request $request)
    {
        try {

            $department = Department::find($request->input('id'));
            $department->name = $request->input('name');
            $department->slug = Str::slug($request->input('name'));
            $department->save();

            return redirect('hr/department')->with('success','Department edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function departmentStaff(Request $request, $department_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_id'] = $department_id;

            $this->data['staff'] = User::where('company_id', $company->id)
                ->where('department_id',$department_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->whereRaw('department_id IS NULL or department_id = ?','0')
                ->orderBy('id','desc')
                ->get();


            if(isset($_POST) && !empty($_POST))
            {
                $user_id = $request->input('user_id');

                $user = User::find($user_id);
                $user->department_id = $department_id;
                $user->save();

                if($user)
                {
                    //assign department courses to staff
                    AssignDepartmentCoursesToStaff::dispatch($user);

                    session(['success'=>'Staff added to department!']);
                    return back();
                }
            }


            return view('hr.staff.hr_department_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }



}
