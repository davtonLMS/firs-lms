<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\Plan;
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

            $plan = Plan::all();
            $plan_array = [];

            foreach ($plan as $item)
            {
                if( $item->annual_cost == 0)
                {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost;
                    $quarter_cost = $item->annual_cost;
                } else {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost / 2;
                    $quarter_cost = $item->annual_cost / 4;
                }

                $array['id'] = $item->id;
                $array['min'] = $item->min_staff;
                $array['max'] = $item->max_staff;
                $array['annual'] = $annual_cost;
                $array['biannual'] = $biannual_cost;
                $array['quarter'] = $quarter_cost;

                array_push($plan_array, $array);
            }

            $this->data['plan'] = json_encode($plan_array);

            $this->data['billing_page'] = 'yes';

            return view('hr.setting.billing')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function getPlanBilling(Request $request, $domain)
    {
        try {
            $company = $request->tenant;

            session([
                'success'=>'Add or select a card to charge',
                'plan_cost'=>$request->input('plan_cost'),
                'frequency'=>$request->input('frequency'),
                'staff_count'=>$request->input('staff_count'),
                'plan_id'=>$request->input('plan_id'),
                'currency'=>$request->input('currency')]);

            return redirect('hr/billing/cards');


        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function cards(Request $request, $domain)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['cards'] = $cards = Card::where('company_id',$company->id)->get();

            return view('hr.setting.cards')->with($this->data);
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
