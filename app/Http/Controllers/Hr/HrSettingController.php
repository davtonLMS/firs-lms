<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class HrSettingController extends Controller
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
    public function billing(Request $request, $domain)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.billing')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function setting(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.setting')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function companyProfileView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.company_profile')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function companyProfileSave(Request $request)
    {
        try {

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function changePasswordView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.change_password')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function changePasswordSave(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.company_profile')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function customizeDashboardView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.setting.customize_dashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function customizeDashboardSave(Request $request)
    {
        try {

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
