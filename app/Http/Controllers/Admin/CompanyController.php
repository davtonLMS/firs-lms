<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompanyController extends Controller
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
        try
        {
            $this->data['title'] = 'Manage Companies';

            $this->data['companies'] = Company::orderBy('id','desc')->paginate($this->page_count);

            if(isset($_POST) && !empty($_POST))
            {
                //add company
                $name = $request->input('name');
//                $slug = Str::slug($name);
                $email = $request->input('email');
                $phone = $request->input('phone');
                $domain = $request->input('domain');

                $is_exist = Company::where('domain',$domain)->first();

                if(is_object($is_exist))
                {
                    session(['error'=>'Company exist']);
                    return redirect('company');
                } else {
                    //insert company
                    $company = new Company();

                    $company->name = $name;
                    $company->slug = Str::slug($name);
                    $company->email = $email;
                    $company->phone = $phone;
                    $company->domain = $domain;
//                    $company->status_id = Status::getId('active');
                    $company->save();

                    if($company){
                        //create hr account on user
                        $password = config('app.password');
                        $user = new User();
                        $user->email = $email;
                        $user->phone = $phone;
                        $user->role_id = Role::getId('hr');
                        $user->password = Hash::make($password);
                        $user->email_verified_at = date('Y-m-d');
                        $user->save();

                        //attach user to company
                        $company_staff = new CompanyStaff();
                        $company_staff->user_id = $user->id;
                        $company_staff->company_id = $company->id;
                        $company_staff->save();

                        $full_domain = 'https://' . $domain . '.' . config('app.domain');



                        $msg = Emailcontent::getContent('welcome-hr');
                        $msg = str_replace('{{company}}', $name, $msg);
                        $msg = str_replace('{{domain}}', $full_domain, $msg);

                        $mail = new Mail;
                        $mail->subject = 'Welcome to '.config('app.name');
                        $mail->to = $email;
                        $mail->content = $msg;
                        $mail->save();

                        SendEmail::dispatch($mail);

                        session(['success'=>'Company Created successfully!']);
                        return redirect('company');
                    }
                }

            }

            return view('admin.company.company')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function reports(Request $request, $company_id)
    {
        try
        {
            $this->data['title'] = 'Manage Company Reports';

            return view('admin.company.company_reports')->with($this->data);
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

    public function allDepartments(Request $request)
    {
        try
        {
            $this->data['title'] = 'Manage Departments';

            $this->data['departments'] = Department::orderBy('id','desc')->has('company')->has('staff')->paginate($this->page_count);

//            dd($this->data['departments']);

            return view('admin.company.all_department')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


}
