<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Course;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subscription;
use App\Models\User_company;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class HomeController extends Controller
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
//            $companyArray = User_company::where('user_id',Auth::id())->get("company_id");
            $companyArray = User_company::where('user_id', Auth::id())->pluck('company_id')->toArray();
            $courseCount = Course::whereIn('company_id', $companyArray)->count();
            $userCount = User::whereIn('company_id', $companyArray)->count();
            // Get the current URL without the query string...
            $this->data['company_count'] = User_company::where('user_id',Auth::id())->count();
            $this->data['courses_count'] = $courseCount;
            $this->data['user_count'] = $userCount;
            $this->data['pagename'] = 'dashboard';
            $role_id = Role::getId('staff');
            $this->data['staff_count'] = User::whereIn('company_id',$companyArray)->count();

            return view('company_admin.home.admin_home')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }



    }
}
