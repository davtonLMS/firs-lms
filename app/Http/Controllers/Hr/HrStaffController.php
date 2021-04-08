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
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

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
        $this->data['pagename'] = 'staff';
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;

            $this->data['staff_page'] = 'yes';

            $staff_role_id = Role::getId('staff');
            $this->data['gender'] = Gender::all();
            $this->data['departments'] = Department::where('company_id',$company->id)->get();
            $this->data['staff_tab'] = false;
            $this->data['group_tab'] = false;
            $active_tab = session()->pull('active_tab');
            if(!is_null($active_tab)){
                switch ($active_tab){
                    case "group":
                        $this->data['group_tab'] = true;
                        break;

                    case "staff":
                        $this->data['staff_tab'] = true;
                        break;

                    default:
                        $this->data['staff_tab'] = true;
                        break;
                }
            } else {
                $this->data['staff_tab'] = true;
            }

            if(count($_GET) > 0) {


                if(isset($_GET['sd']) && isset($_GET['ed'])){
                    $fromDate = $_GET['sd'];
                    $toDate = $_GET['ed'];

                    $this->data['staffs'] = User::where('company_id',$company->id)
                        ->where('role_id',$staff_role_id)
                        ->orderBy('id','desc')
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->paginate($this->page_count);

                    $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                        ->has('course')
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->has('company')
                        ->get();


                    $this->data['department'] = Department::where('company_id',$company->id)
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->get();



                    $this->data['groups'] = Group::where('company_id',$company->id)
                        ->orderBy('id','desc')
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->paginate($this->page_count);

                    $this->data['company_groups'] = Group::where('company_id',$company->id)
                        ->orderBy('id','desc')
                        ->get();
                } else {
                    $this->data['staffs'] = User::where('company_id',$company->id)
                        ->where('role_id',$staff_role_id)
                        ->orderBy('id','desc')
                        ->paginate($this->page_count);

                    $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                        ->has('course')
                        ->has('company')
                        ->get();


                    $this->data['department'] = Department::where('company_id',$company->id)
                        ->get();



                    $this->data['groups'] = Group::where('company_id',$company->id)
                        ->orderBy('id','desc')
                        ->paginate($this->page_count);

                    $this->data['company_groups'] = Group::where('company_id',$company->id)
                        ->orderBy('id','desc')
                        ->get();
                }



            } else {

                $this->data['staffs'] = User::where('company_id',$company->id)
                    ->where('role_id',$staff_role_id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);

                $this->data['company_courses'] = Course_company::where('company_id',$company->id)
                    ->has('course')
                    ->has('company')
                    ->get();


                $this->data['department'] = Department::where('company_id',$company->id)
                    ->get();



                $this->data['groups'] = Group::where('company_id',$company->id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);

                $this->data['company_groups'] = Group::where('company_id',$company->id)
                    ->orderBy('id','desc')
                    ->get();
            }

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

            return view('hr.staff.hrstaff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function getJsonStaff(Request $request, $domain)
    {
        try {

            $company = $request->tenant;


            $staff_role_id = Role::getId('staff');
            $staffs = User::where('company_id',$company->id)
                ->where('role_id',$staff_role_id)
                ->orderBy('id','desc')
                ->get();

            $data = array();
            for ($i=0; $i<count($staffs); $i++){
                $array['i'] = $i + 1;
                $array['id'] = $staffs[$i]->id;
                $array['name'] = $staffs[$i]->firstname.' '.$staffs[$i]->lastname;
                $array['email'] = $staffs[$i]->email;
                $array['gender'] = is_object($staffs[$i]->gender) ? $staffs[$i]->gender->name : "";
                $array['department'] = is_object($staffs[$i]->department) ? $staffs[$i]->department->name : "";
                $array['registered'] = $staffs[$i]->department->created_at;

                array_push($data, $array);
            }

            return response()->json($data, 200);
        } catch (\Exception $e){
            return response()->json(array(), 500);
        }

    }

    public function add(Request $request, $domain)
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
                $user->phone = $staff_phone;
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
                $user_name =  $user->firstname.' '.$user->lastname;

                $url = 'https://' . $domain . '.' .config('app.domain');

                $msg = Emailcontent::getContent('welcome-staff');
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{url}}', $url, $msg);
                $msg = str_replace('{{email}}', $email, $msg);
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

    public function editStaff(Request $request, $domain)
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

            return redirect('hr/staff')->with('success','Staff record edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function upload(Request $request, $domain)
    {
        try {
            $company = $request->tenant;

            $gender_male = Gender::where('name','Male')->first();
            $gender_female = Gender::where('name','Female')->first();

            $staff_role_id = Role::getId('staff');
            $active_status_id = Status::getId('active');
            $today = date('Y-m-d');
            $mail_template = Emailcontent::getContent('welcome-staff');


            if($request->hasFile('excel')){

                $rows = Excel::toArray(new ExcelImport(), request()->file('excel'));

                if(is_array($rows[0])){
                        $i=0; $m=0; foreach ($rows[0] as $item) {
                            # code...
                            if($i > 0){

                                $firstname = isset($item[0]) ? $item[0] : '';
                                $lastname = isset($item[1]) ? $item[1] : '';
                                $email   = isset($item[2]) ? $item[2] : '';
                                $staff_id = isset($item[3]) ? $item[3] : '';
                                $staff_phone = isset($item[4]) ? $item[4] : uniqid().time();
                                $staff_level = isset($item[5]) ? $item[5] : '';
                                $gender_name = isset($item[6]) ? $item[6] : '';
                                $departmentName = isset($item[7]) ? $item[7] : '';

                                $departmentSlug = Str::slug($departmentName);

                                if(isset($firstname) && isset($lastname) && isset($email)){

                                    //check if department exist
                                    $department = Department::where('slug',$departmentSlug)->first();

                                    if(!is_object($department)){
                                        //department does not exist, create a new one
                                        $department = new Department();
                                        $department->company_id = $company->id;
                                        $department->name = $departmentName;
                                        $department->slug = $departmentSlug;
                                        $department->save();
                                    }

                                    $gender_id = ($gender_name == 'Male') ? $gender_male->id : $gender_female->id;

                                    //check if email exists in database
                                    $user_exist = User::where('email',$email)->first();

                                    if(is_object($user_exist)){
                                        $user = $user_exist;
                                    } else {
                                        //check if phone exists in database
//                                        $phone_exist = User::where('phone',$staff_phone)->first();

//                                        if(!is_object($phone_exist))
//                                        {
                                            $password = uniqid();
                                            $user = new User();
                                            $user->company_id = $company->id;
                                            $user->department_id = $department->id;
                                            $user->staffid = $staff_id;
                                            $user->stafflevel = $staff_level;
                                            $user->firstname = $firstname;
                                            $user->lastname = $lastname;
                                            $user->email = $email;
                                            $user->gender_id = $gender_id;
                                            $user->phone = $staff_phone;
                                            $user->role_id = $staff_role_id;
                                            $user->email_verified_at = $today;
                                            $user->status_id = $active_status_id;
                                            $user->password = Hash::make($password);
                                            $user->save();


                                            //send email
                                            $mail = new Mail;
                                            $mail->subject = 'Welcome to '.getConfig('app.name');
                                            $mail->to = $email;
                                            $user_name =  $user->firstname.' '.$user->lastname;
                                            $url = 'https://' . $domain . '.' .config('app.domain');

                                            $msg = $mail_template;
                                            $msg = str_replace('{{name}}', $user_name, $msg);
                                            $msg = str_replace('{{url}}', $url, $msg);
                                            $msg = str_replace('{{email}}', $email, $msg);
                                            if(is_object($user_exist)){
                                                $msg = str_replace('{{password}}', "Use your existing password", $msg);
                                            } else {
                                                $msg = str_replace('{{password}}', $password, $msg);
                                            }
                                            $mail->content = $msg;
                                            $mail->save();

                                            SendEmail::dispatch($mail);

                                            $m++;
//                                        }
                                    }

                                }
                            }
                            $i++;}


                        return redirect('hr/staff')->with('success', $m . ' staff onboarded successfully!');
                    }
            }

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

    public function departmentStaff(Request $request, $domain, $department_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['department_id'] = $department_id;

            $this->data['staff'] = User::where('company_id', $company->id)
                ->where('department_id',$department_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            $this->data['all_staffs'] = User::where('company_id', $company->id)
                ->whereNull('department_id')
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

    public function removeDepartmentStaff(Request $request, $domain, $user_id)
    {
        try {

            $user = User::find($user_id);
            $user->department_id = NULL;
            $user->save();

            DisableAssignedUserDepartmentCourses::dispatch($user);

            session(['success'=>'Staff has been removed from the department']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function deleteDepartment(Request $request, $domain, $department_id)
    {
        try {

            User::where('department_id',$department_id)
            ->update(['department_id'=>NULL]);

            $department = Department::find($department_id);
            $department->delete();

            //run background jobs to remove courses attached
            DeleteDepartmentCourses::dispatch($department);

            session(['success'=>'Department deleted successfully!']);
            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function editGroup(Request $request)
    {
        try {

            $this->data['company'] = $company = $request->tenant;


            $group = Group::find($request->input('group_id'));
            $group->name = $request->input('group_name');
            $group->slug = Str::slug($request->input('group_name'));
            $group->save();

            session(['active_tab'=>'group']);
            return redirect('hr/staff')->with('success','Learning Group edited!');


        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupStaff(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['group_id'] = $group_id;
            $this->data['group'] = $group = Group::find($group_id);
            if(!is_object($this->data['group'])){
                return back()->with('error','group is invalid');
            }

            $this->data['allstaff'] = User::where('company_id', $company->id)->get();
            $this->data['staff'] = Group_staff::where('group_id', $group_id)
                ->with('user')
                ->orderBy('id','desc')
                ->paginate($this->page_count);


            //add staff to group
            if(isset($_POST) && !empty($_POST)){
                $user_id = $request->input('user_id');
                $staff = User::find($user_id);
                $is_exist = Group_staff::where('group_id',$group_id)->where('user_id',$user_id)->first();


                $email_notification = Email_notification::getId('add-group');
                $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

                if(!is_object($is_exist))
                {
                    $groupStaff = new Group_staff();
                    $groupStaff->group_id = $group_id;
                    $groupStaff->user_id = $user_id;
                    $groupStaff->save();

                    if($groupStaff){

                        //send email
                        $mail = new Mail;
                        $mail->subject = 'Learning Group';
                        $mail->to = $staff->email;
                        $mail->user_id = $staff->email;
                        $mail->email_notification_id = $email_notification_id;
                        $user_name =  $staff->firstname.' '.$staff->lastname;


                        $msg = Emailcontent::getContent('add-group');
                        $msg = str_replace('{{group}}', $group->name, $msg);
                        $msg = str_replace('{{name}}', $user_name, $msg);
                        $mail->content = $msg;
                        $mail->save();

                        SendEmail::dispatch($mail);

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

    public function assignCourseToGroup(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['allstaff'] = User::where('company_id', $company->id)
                ->where('role_id',Role::getId('hr'))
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


            return view('hr.staff.hr_group_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function assignCourseToGroupRaw(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $course_id = $request->input('course_id');
            $group_id = $request->input('assign_course_to_staff_group_id');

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

    public function assignStaffGroupRaw(Request $request, $domain)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $group_id = $request->input('group_id');
            $user_id = $request->input('assign_staff_to_group_id');
            $is_exist = Group_staff::where('user_id',$user_id)
                ->where('group_id',$group_id)
                ->first();

            if(is_object($is_exist)){
                session(['error'=>'Staff already attached to group!']);
                return back();
            }


            $group_staff = new Group_staff();
            $group_staff->group_id = $group_id;
            $group_staff->user_id = $user_id;
            $group_staff->save();

            if($group_staff){
                //re-assign all courses assigned group to user
                session(['success'=>'Staff added to group']);
            } else {
                session(['error'=>'Unable to add staff to group!']);
            }

            return back();

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function disableStaff(Request $request, $domain, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            //check if user is assigned
            $user = User::find($user_id);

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

    public function enableStaff(Request $request, $domain, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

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

    public function deleteGroup(Request $request, $domain, $group_id)
    {
        try {
            //check if user is assigned
            $group = Group::find($group_id);

            if(is_object($group)){
//                $group->status_id = Status::getId('inactive');
//                $group->save();

                DisableAssignedGroupCourses::dispatch($group);

                //delete
                $group->delete();

                session(['success'=>'Group Deleted!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();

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
