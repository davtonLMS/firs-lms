<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Course_company;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Role;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class HrDashboardController extends Controller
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

            dd($request->tenant);

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'dashboard';

            $roleId = Role::getId('staff');
            $this->data['staff_count'] = User::where('company_id',$company->id)->where('role_id',$roleId)->count();
            $this->data['course_count'] = Course_company::where('company_id',$company->id)->has('course')->count();
            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('hr.dashboard.hrdashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
