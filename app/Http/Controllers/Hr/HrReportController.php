<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\CompanyStaff;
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
