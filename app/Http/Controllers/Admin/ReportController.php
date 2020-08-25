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
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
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
            $this->data['staff_count'] = User::where('role_id',$staff_id)->count();
            $this->data['companies_count'] = Company::count();
            $this->data['active_companies_count'] = Company::where('status_id',$active_id)->count();

            return view('admin.report.report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
