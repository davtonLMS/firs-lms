<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\CompanyStaff;
use App\Models\CourseUser;
use App\Models\Department;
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
//        $this->data['company'] =  $request->tenant;
//
//


    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        try {

            $this->data['subscription'] = $request->subscription;
            $this->data['company'] = $company = $request->tenant;

            $this->data['staff_count'] = CompanyStaff::where('company_id',$company->id)->count();
            $this->data['course_count'] = CourseUser::where('company_id',$company->id)->count();
            $this->data['department_count'] = Department::where('company_id',$company->id)->count();

            return view('hr.dashboard.hrdashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
