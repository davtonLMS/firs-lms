<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Import\ExcelImport;
use App\Jobs\SendEmail;
use App\Models\Category;
use App\Models\Company;
use App\Models\Country;
use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_company;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Device;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Learning_path;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Quiz_result;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Status;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User_company;
use App\User;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use Maatwebsite\Excel\Facades\Excel;

use function GuzzleHttp\Promise\all;

class CompanyController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $page_count = 50;
    protected $data = array();
    public function __construct()
    {
        $this->data['i'] = setRow($this->page_count);
        $this->data['t'] = setRow($this->page_count);
        $this->data['n'] = setRow($this->page_count);
        $this->data['m'] = setRow($this->page_count);
        $this->data['pagename'] = 'company';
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
            $this->data['title'] = 'Manage Companies';
            $this->data['company_page'] = 'yes';
            $this->data['country'] = Country::all();
            $this->data['status'] = Status::all();
            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();
//            $courseCount = Course::whereIn('company_id', $companyArray)->count();

            if(count($_GET) > 0)
            {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                if(isset($_GET['sid']) && $_GET['sid'] != "")
                {

                    $this->data['companies'] = Company::where('status_id',$_GET['sid'])
                        ->orderBy('id','desc')
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->paginate($this->page_count);

                } else {

                    $this->data['companies'] = Company::whereBetween('created_at',[$fromDate, $toDate])
                        ->orderBy('id','desc')
                        ->paginate($this->page_count);
                }

                if(isset($_GET['sd']) && isset($_GET['ed'])){

                }

            } else {
                $this->data['companies'] = Company::whereIn('id',$companyArray)->paginate($this->page_count);
            }


            if(isset($_POST) && !empty($_POST))
            {
                //add company
                $name = $request->input('name');
                $email = $request->input('email');
                $phone = $request->input('phone');
                $domain = $request->input('domain');

                $is_exist = Company::where('domain',$domain)->first();
                $email_exist = User::where('email',$email)->first();

                if(is_object($email_exist))
                {
                    return redirect('company')->with('error','HR email exist, use another');
                }

                if(is_object($is_exist))
                {
                    return redirect('company')->with('error','Company exist');
                } else {

                    $company_slug = Str::slug($name);
                    $is_company_exist = Company::where('slug',$company_slug)->first();
                    $is_user_exist = User::where('email',$email)
                        ->where('phone',$phone)
                        ->first();

                    if(is_object($is_company_exist) || is_object($is_user_exist))
                    {
                        return redirect('company')->with('error','Company or User existed!');
                    }

                    //insert company
                    $company = new Company();

                    $company->name = $name;
                    $company->slug = Str::slug($name);
                    $company->email = $email;
                    $company->phone = $phone;
                    $company->domain = $domain;
                    $company->save();

                    if($company){

                        //create hr account on user
                        $password = time();
                        $user = new User();
                        $user->email = $email;
                        $user->phone = $phone;
                        $user->company_id = $company->id;
                        $user->role_id = Role::getId('hr');
                        $user->password = Hash::make($password);
                        $user->email_verified_at = date('Y-m-d');
                        $user->save();

                        $full_domain = 'https://' . $domain . '.' . config('app.domain');
                        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                        if ($company->url != "") {
                            $full_domain = $company->url;
                            $loginUrl = $company->url.'/login';
                        }

                        $msg = Emailcontent::getContent('welcome-hr');
                        $msg = str_replace('{{company}}', $name, $msg);
                        $msg = str_replace('{{domain}}', $full_domain, $msg);
                        $msg = str_replace('{{email}}', $email, $msg);
                        $msg = str_replace('{{password}}', $password, $msg);
                        $msg = str_replace('{{login}}', $loginUrl, $msg);

                        $mail = new Mail;
                        $mail->subject = 'Welcome to '.config('app.name');
                        $mail->to = $email;
                        $mail->company_id = $company->id;
                        $mail->content = $msg;
                        $mail->save();

                        SendEmail::dispatch($mail);

                        return redirect('company')->with('success','Company Created successfully!');
                    }
                }

            }

            return view('company_admin.company.company')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function setManualPayment(Request $request, $company_id)
    {
        // dd($request->all());
        //check if user has added a card
        $company = Company::find($company_id);

        $this->data['subscription'] = $company->currentSubscription();

//        dd($this->data['subscription']);

        $this->data['pagename'] = 'billing';

        if(is_object($this->data['subscription'])){
            $this->data['subscription_plan'] = $this->data['subscription']->plan;
            $this->data['enddate'] = $this->data['subscription']->enddate;
        } else {
            $this->data['subscription_plan'] = null;
            $this->data['enddate'] = null;
        }

        $plan = Plan::all();
        $plan_array = [];

        foreach ($plan as $item)
        {
            if( $item->annual_cost == 0)
            {
                $annual_cost = $item->annual_cost;
                $biannual_cost = $item->annual_cost;
                $quarter_cost = $item->annual_cost;
            } else {
                $annual_cost = $item->annual_cost;
                $biannual_cost = $item->annual_cost / 2;
                $quarter_cost = $item->annual_cost / 4;
            }

            $array['id'] = $item->id;
            $array['name'] = $item->name;
            $array['min'] = $item->min_staff;
            $array['max'] = $item->max_staff;
            $array['annual'] = $annual_cost;
            $array['biannual'] = $biannual_cost;
            $array['quarter'] = $quarter_cost;

            array_push($plan_array, $array);
        }

        $this->data['plan'] = json_encode($plan_array);

        // dd($this->data['plan']);
        $this->data['billing_page'] = 'yes';

        if(isset($_POST) && !empty($_POST))
        {
            $staff_count = $request->input('staff_count');
            $frequency = $request->input('frequency');
            $currency = $request->input('currency');
            $plan_cost = $request->input('plan_cost');
            $amount = $request->input('amount');
            $plan_id = $request->input('plan_id');

            //get company hr
            $hr = User::where('role_id',Role::getId('hr'))
                ->where('company_id',$company_id)
                ->orderBy('id','asc')
                ->first();

            if(!is_object($hr)){
                return back()->with('error','company has no hr');
            }


            $reference_name = 'mp_';
//            $amount = $plan_cost;
            $description = 'Manual Payment for Subscription';


            do {
                $reference = $reference_name . $company_id . time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while (!is_null($is_exist));


            //SAVE INTO TRANSACTION
            $transaction = new Transaction;
            $transaction->company_id = $company->id;
            $transaction->user_id = $hr->id;
            $transaction->plan_id = $plan_id;
            $transaction->staff_count = $staff_count ?? '';
            $transaction->frequency = $frequency ?? '';
            $transaction->reference = $reference;
            $transaction->amount = $amount;
            $transaction->status_id = Status::getId('success');
            $transaction->description = $description;
            $transaction->save();


            $company = $transaction->company;
            $subscription = new Subscription();
            $subscription->company_id   = $transaction->company_id;
            $subscription->plan_id      = $transaction->plan_id;
            $subscription->staff_count  = $transaction->staff_count;
            $subscription->frequency    = $transaction->frequency;
            $subscription->cost    = $transaction->amount;
            $subscription->startdate    = date('Y-m-d');

            //get frequency
            switch ($transaction->frequency)
            {
                case 'annual':
                    $enddate = CarbonImmutable::now()->add(365, 'day');
                    break;

                case 'biannual':
                    $enddate = CarbonImmutable::now()->add(182, 'day');
                    break;

                case 'quarter':
                    $enddate = CarbonImmutable::now()->add(90, 'day');
                    break;
            }

            $subscription->enddate = $enddate;
            $subscription->save();

            //update subscription
            $transaction->subscription_id = $subscription->id;
            $transaction->save();

            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
            if ($company->url != "") {
                $loginUrl = $company->url.'/login';
            }

            //send mail to user
            $msg = Emailcontent::getContent('new-subscription');
            $msg = str_replace('{{staff_count}}', $transaction->staff_count, $msg);
            $msg = str_replace('{{frequency}}', $transaction->frequency, $msg);
            $msg = str_replace('{{cost}}', money_price($transaction->amount), $msg);
            $msg = str_replace('{{startdate}}', date('Y-m-d'), $msg);
            $msg = str_replace('{{enddate}}', $enddate, $msg);
            $msg = str_replace('{{login}}', $loginUrl, $msg);


            $mail = new Mail;
            $mail->subject = 'New Subscription';
            $mail->to = $company->email;
            $mail->content =  $msg;
            $mail->company_id = $company->id;
            $mail->save();
            SendEmail::dispatch($mail);



            //send mail to admin
            $msg = Emailcontent::getContent('new-subscription-admin');
            $msg = str_replace('{{company}}', $company->name ?? '', $msg);
            $msg = str_replace('{{staff_count}}', $transaction->staff_count, $msg);
            $msg = str_replace('{{frequency}}', $transaction->frequency, $msg);
            $msg = str_replace('{{cost}}', money_price($transaction->amount), $msg);
            $msg = str_replace('{{startdate}}', date('Y-m-d'), $msg);
            $msg = str_replace('{{enddate}}', $enddate, $msg);


            $mail = new Mail;
            $mail->subject = 'New Subscription';
            $mail->to = Setting::getValue('admin_email');
            $mail->content =  $msg;
            $mail->company_id = $company->id;
            $mail->save();
            SendEmail::dispatch($mail);


            return redirect('company')->with('success', 'Subscription renewed manually');
        }

        return view('company_admin.company.company_setpayment')->with($this->data);
    }

    public function edit(Request $request)
    {
        try
        {
                //add company
                $name = $request->input('name');
                $email = $request->input('email');
                $phone = $request->input('phone');
                $company_id = $request->input('company_id');

                $email_exist = User::where('email',$email)
                    ->where('company_id','!=',$company_id)
                    ->first();

                if(is_object($email_exist))
                {
                    session(['error'=>'Email exist, please use another email']);
                    return redirect('company');
                }
                //insert company
                $company = Company::find($company_id);

                $company->name = $name;
                $company->slug = Str::slug($name);
                $company->email = $email;
                $company->phone = $phone;
                $company->save();

                if($company){
                    session(['success'=>'Company edited successfully!']);
                } else {
                    session(['error'=>'Unable to edit company']);
                }

                return redirect('company');
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function leaderboard(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Leaderboard';
            $this->data['company_id'] = $company_id;


            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();
//            $courseCount = Course::whereIn('company_id', $companyArray)->count();
//            $userCount = User::whereIn('company_id', $companyArray)->count();

            $this->data['board'] = Quiz_result::whereIn('company_id', $companyArray)
                ->has('company')
                ->orderBy('percent','desc')
                ->has('quiz')
                ->has('user')
                ->get();
            return view('company_admin.company.c_leaderboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function staff(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Staffs';
            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();

            $this->data['department'] = Department::whereIn('company_id',$companyArray)->get();
            $this->data['gender'] = Gender::all();
            $this->data['company_id'] = $company_id;
            $this->data['company'] = Company::all();
            $role_id = Role::getId('staff');

            if(count($_GET) > 0) {
                $fromDate = isset($_GET['sd']) ? $_GET['sd'] : '';
                $toDate = isset($_GET['ed']) ? $_GET['ed'] : '';

                if($fromDate != '' && $toDate != '')
                {
                    $this->data['staffs'] = User::whereIn('company_id',$companyArray)
                        ->where('role_id',$role_id)
                        ->whereBetween('created_at',[$fromDate, $toDate])
                        ->paginate($this->page_count);
                }   else {
                    $this->data['staffs'] = User::whereIn('company_id',$companyArray)
                        ->where('role_id',$role_id)
                        ->paginate($this->page_count);
                }



                $this->data['groups'] = Group::whereIn('company_id',$companyArray)
                    ->orderBy('id','desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);


            } else {
                $this->data['staffs'] = User::whereIn('company_id',$companyArray)
                    ->where('role_id',$role_id)
                    ->paginate($this->page_count);


                $this->data['groups'] = Group::whereIn('company_id',$companyArray)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);
            }


//            $this->data['add_staff_url'] = url('company/addstaff/' . $company_id);
//            $this->data['upload_staffs_url'] = url('company/uploadstaff/' . $company_id);



            $this->data['company_groups'] = Group::whereIn('company_id',$companyArray)
                ->orderBy('id','desc')
                ->get();


            $this->data['company_courses'] = Course_company::whereIn('company_id',$companyArray)
                ->has('course')
                ->has('company')
                ->get();


            $this->data['staffpage'] = 'yes';

            return view('company_admin.company.c_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function assignStaffGroupRaw(Request $request)
    {
        try {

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

    public function assignStaffCourseRaw(Request $request)
    {
        try {

            //check if user is assigned
            $company_id = $request->input('company_id');
            $course_id = $request->input('course_id');
            $user_id = $request->input('user_id');
            $is_exist = Course_user::where('user_id',$user_id)
                ->where('company_id',$company_id)
                ->where('course_id',$course_id)
                ->where('status_id',$course_id)
                ->first();

            if(is_object($is_exist)){
                return back()->with('error','Staff already attached to course!');
            }

            $staff = User::find($user_id);

            $course_user = new Course_user();
            $course_user->user_id = $user_id;
            $course_user->course_id = $course_id;
            $course_user->company_id = $company_id;
            $course_user->assigned_date = date('Y-m-d');
            $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
            $course_user->department_id = $staff->department_id;
            $course_user->save();

            return back()->with('success','Staff attached to course');

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function departmentStaffs(Request $request, $department_id)
    {
        try
        {
            $this->data['title'] = 'Manage Department Staffs';
            $this->data['department'] = $department = Department::find($department_id);
            $this->data['company_id'] = $department->company_id;
            $this->data['department_id'] = $department->id;
            $this->data['gender'] = Gender::all();
            $role_id = Role::getId('staff');
            $this->data['staffs'] = User::where('department_id',$department_id)
                ->where('role_id',$role_id)
                ->paginate($this->page_count);

            $this->data['groups'] = Group::where('company_id',$department->company_id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            $this->data['company_groups'] = Group::where('company_id',$department->company_id)
                ->orderBy('id','desc')
                ->get();


            $this->data['add_staff_url'] = url('company/addstaff/' . $department->company_id);
            $this->data['upload_staffs_url'] = url('company/uploadstaff/' . $department->company_id);



            $this->data['company_courses'] = Course_company::where('company_id',$department->company_id)
                ->has('course')
                ->has('company')
                ->get();

            return view('company_admin.company.department_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function addStaff(Request $request, $company_id)
    {
        try {
            $company = Company::find($company_id);


            $email = $request->input('email');
            $firstname = $request->input('firstname');
            $lastname = $request->input('lastname');
            $gender_id = $request->input('gender_id');
            $department_id = $request->input('department_id');
            $staff_id = $request->input('staff_id');
            $staff_phone = $request->input('staff_phone');
            $staff_level = $request->input('staff_level');

            //check if email exists in database
            $user_exist = User::where('email',$email)->first();

            if(is_object($user_exist)){
                session(['error'=>'email exists, please use another!']);
                return redirect('company/staff/' . $company_id);
            } else {
                //check if phone exists in database
                $phone_exist = User::where('phone',$staff_phone)->first();

                if(is_object($phone_exist))
                {
                    session(['error'=>'phone number exists, please use another!']);
                    return redirect('company/staff/' . $company_id);
                }

                $password = uniqid();
                $user = new User();
                $user->company_id = $company_id;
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
                $user->password = Hash::make($password);
                $user->save();


                //send email
                $mail = new Mail;
                $mail->subject = 'Welcome to '.getConfig('app.name');
                $mail->to = $email;
                $mail->company_id = $company->id;
                $user_name =  $user->firstname.' '.$user->lastname;

                $url = 'http://' . $company->domain . '.' .config('app.domain');
                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->url != "") {
                    $url = $company->url;
                    $loginUrl = $company->url.'/login';
                }

                $msg = Emailcontent::getContent('welcome-staff');
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{url}}', $url, $msg);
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


            return redirect('company/staff/' . $company_id);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function uploadStaffs(Request $request, $company_id)
    {
        try {
            $company = Company::find($company_id);

            $gender_male = Gender::where('name','Male')->first();
            $gender_female = Gender::where('name','Female')->first();

            $staff_role_id = Role::getId('staff');
            $today = date('Y-m-d');
            $mail_template = Emailcontent::getContent('welcome-staff');

            if($request->hasFile('excel')){

                $rows = Excel::toArray(new ExcelImport(), request()->file('excel'));

                if(is_array($rows[0])){
                    $i=0; $m=0; foreach ($rows[0] as $item) {
                        # code...
                        if($i > 0){

                            $firstname = $item[0];;
                            $lastname = $item[1];
                            $email   = $item[2];
                            $staff_id = $item[3];
                            $staff_phone = $item[4];
                            $staff_level = $item[5];
                            $gender_name = $item[6];

                            $gender_id = ($gender_name == 'Male') ? $gender_male->id : $gender_female->id;


                            if(isset($firstname) && isset($lastname) && isset($email)){
                                //check if email exists in database
                                $user_exist = User::where('email',$email)->first();

                                if(is_object($user_exist)){
                                    $user = $user_exist;
                                } else {
                                    //check if phone exists in database
                                    $phone_exist = User::where('phone',$staff_phone)->first();

                                    if(!is_object($phone_exist))
                                    {
                                        $password = uniqid();
                                        $user = new User();
                                        $user->company_id = $company->id;
                                        $user->staffid = $staff_id;
                                        $user->stafflevel = $staff_level;
                                        $user->firstname = $firstname;
                                        $user->lastname = $lastname;
                                        $user->email = $email;
                                        $user->gender_id = $gender_id;
                                        $user->phone = $staff_phone;
                                        $user->role_id = $staff_role_id;
                                        $user->email_verified_at = $today;
                                        $user->password = Hash::make($password);
                                        $user->save();


                                        //send email
                                        $mail = new Mail;
                                        $mail->subject = 'Welcome to '.getConfig('app.name');
                                        $mail->to = $email;
                                        $mail->company_id = $company->id;
                                        $user_name =  $user->firstname.' '.$user->lastname;
                                        $url = 'http://' . $company->domain . '.' .config('app.domain');
                                        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                                        if ($company->url != "") {
                                            $url = $company->url;
                                            $loginUrl = $company->url.'/login';
                                        }

                                        $msg = $mail_template;
                                        $msg = str_replace('{{name}}', $user_name, $msg);
                                        $msg = str_replace('{{url}}', $url, $msg);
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

                                        $m++;
                                    }
                                }

                            }
                        }
                        $i++;}

                    session(['success'=> $m . ' staff(s) onboarded successfully!']);
                    return redirect('hr/staff');
                }
            }

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function department(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Departments';
            $this->data['company_id'] = $company_id;
            $this->data['dept_page'] = 'yes';
            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();

            if(count($_GET) > 0) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['departments'] = Department::whereIn('company_id', $companyArray)
                    ->orderBy('id', 'desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);
            } else {
                $this->data['departments'] = Department::whereIn('company_id', $companyArray)
                    ->orderBy('id', 'desc')
                    ->paginate($this->page_count);
            }

            return view('company_admin.company.c_department')->with($this->data);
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

            return redirect('company/department/'.$department->company_id)->with('success','Department edited!');
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function courses(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Courses';
            $this->data['company_id'] = $company_id;


            $this->data['courses'] = Course::orderBy('id','desc')
                ->where('company_id',$company_id)
                ->with('category')
                ->with('type')
                ->paginate($this->page_count);

            $this->data['company_course_page'] = 'yes';
            $this->data['staff'] = User::where('company_id',$company_id)->get();

            $this->data['learning_paths'] = Learning_path::where('company_id',$company_id)
                ->paginate($this->page_count);


            $this->data['categories'] = Category::whereNull('company_id')
                ->where('group','course')
                ->paginate($this->page_count);

            return view('company_admin.company.c_courses')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function allDepartments(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Departments';
            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();
            $this->data['departments'] = Department::whereIn('company_id',$companyArray)->orderBy('id','desc')->has('company')->has('staff')->paginate($this->page_count);

//            dd($this->data['departments']);

            return view('company_admin.company.all_department')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function disableCompany($company_id)
    {
        try {
            $company = Company::find($company_id);

            if(is_object($company)){
                $company->status_id = Status::getId('inactive');
                $company->save();
                session(['success'=>'Company disabled!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function enableCompany($company_id)
    {
        try {
            $company = Company::find($company_id);

            if(is_object($company)){
                $company->status_id = Status::getId('active');
                $company->save();
                session(['success'=>'Company Activated successfully!']);
            } else {
                session(['error'=>'Record does not exist!']);
            }

            return back();
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }


}
