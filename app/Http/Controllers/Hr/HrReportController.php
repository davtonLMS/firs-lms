<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Course;
use App\Models\Course_company;
use App\Models\Device;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class HrReportController extends Controller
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
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            $this->data['subscription'] = $company->currentSubscription();

            if(is_object($this->data['subscription'])){
                $this->data['plan'] = $this->data['subscription']->plan;
            } else {
                $this->data['plan'] = null;
            }

            $staff_role_id = Role::getId('staff');
            $hr_role_id = Role::getId('hr');
            $active_id = Status::getId('active');
            $inactive_id = Status::getId('inactive');

            $this->data['staff_count'] = User::where('company_id',$company->id)
                ->where('role_id',$staff_role_id)
                ->count();

            $this->data['active_staff_count'] = User::where('company_id',$company->id)
                ->where('role_id',$staff_role_id)
                ->whereNull('status_id')
                ->count();


            $this->data['davton_course_count'] = Course_company::where('company_id',$company->id)
                ->whereNotNull('license_count')
                ->count();

            $this->data['custom_course_count'] = Course::where('company_id',$company->id)
                ->count();


            $this->data['title'] = 'Manage Company Reports';

            $this->data['reportpage'] = 'yes';

            //get total number of device log for company
            $device_total = Device::where('company_id',$company->id)->count();
            $mobile_device_total = Device::where('company_id',$company->id)
                ->where('type',1)
                ->count();
            $desktop_device_total = Device::where('company_id',$company->id)
                ->where('type',2)
                ->count();

            if($device_total == 0)
            {
                $this->data['mobile_percent'] = 0;
                $this->data['desktop_percent'] = 0;

            } else {
                $this->data['mobile_percent'] = ($mobile_device_total * 100)/$device_total;
                $this->data['desktop_percent'] = ($desktop_device_total * 100)/$device_total;

            }


            return view('hr.report.hr_report_home')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }


    public function staff(Request $request, $domain, $user_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            return view('hr.report.hr_report_staff')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function groupReport(Request $request, $domain, $group_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['report_staff_page'] = 'yes';

            return view('hr.report.hr_group_report')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
