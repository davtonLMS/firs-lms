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
use App\Models\Course;
use App\Models\Department;
use App\Models\Device;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
use App\Models\Transaction;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReportController extends Controller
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
            $this->data['title'] = 'Manage Reports';

            $this->data['reportpage'] = 'yes';
            $this->data['course_count'] = Course::count();
            $staff_id = Role::getId('staff');
            $active_id = Status::getId('active','account');
            $success_status_id = Status::getId('success','txn');
            $this->data['staff_count'] = User::where('role_id',$staff_id)->count();
            $this->data['companies_count'] = Company::count();
            $this->data['active_companies_count'] = Company::where('status_id',$active_id)->count();

            $this->data['course_revenue'] = Transaction::where('status_id',$success_status_id)
                ->has('course')
                ->sum('amount');

            $this->data['subscription_revenue'] = Transaction::where('status_id',$success_status_id)
                ->has('subscription')
                ->sum('amount');


            //get total number of device log for company
            $device_total = Device::count();
            $mobile_device_total = Device::where('type',1)->count();
            $desktop_device_total = Device::where('type',2)->count();

            if($device_total == 0)
            {
                $this->data['mobile_percent'] = 0;
                $this->data['desktop_percent'] = 0;

            } else {
                $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
                $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

            }


            return view('admin.report.report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
