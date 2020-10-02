<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class HrWebinarController extends Controller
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

            $this->data['webinars'] = Webinar::where('company_id',$company->id)
                ->paginate($this->page_count);

            $this->data['webinar_page'] = 'yes';
            return view('hr.webinar.webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }


    public function save(Request $request)
    {
        try {



        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function report(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            return view('hr.dashboard.hrdashboard')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
