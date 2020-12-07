<?php

namespace App\Http\Controllers\Staff;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
//use App\Models\Company_staff;
use App\Jobs\SendEmail;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Course_request;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SfWebinarController extends Controller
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
        try {

            $user_id = Auth::id();

            $this->data['company'] = $company = $request->tenant;

            $this->data['assigned_course'] = Course_user::where('user_id',$user_id)->has('course')->get();

            return view('staff.webinar.staff_webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
