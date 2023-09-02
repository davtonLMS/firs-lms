<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;

use App\Models\Certificate_user;
use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class HrCertificateController extends Controller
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
        $this->data['t'] = setRow($this->page_count);
        $this->data['pagename'] = 'certificate';
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            if(isset($_GET['sd']) &&  isset($_GET['ed']) && $_GET['sd'] != '' && $_GET['ed'] != '') {
                $fromDate = isset($_GET['sd']) ? $_GET['sd'] : '';
                $toDate = isset($_GET['ed']) ? $_GET['ed'] : '';

                $this->data['certs'] = Certificate_user::orderBy('id','desc')
                    ->where('company_id',$company->id)
                    ->has('user')
                    ->has('course')
                    ->with('user')
                    ->with('course')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);
            } else if(isset($_GET['name'])) {
                $words = explode(' ', $_GET['name']);
                $firstword = $words[0];
                $lastword = @$words[1];

                $staff = User::where('company_id',$company->id)
                    ->orWhere('firstname', 'LIKE', '%'. $firstword .'%')
                    ->orWhere('lastname', 'LIKE', '%'. $lastword .'%')
                    ->select('id')
                    ->first();
                dd($staff);

                $this->data['certs'] = Certificate_user::orderBy('id','desc')
                    ->where('company_id',$company->id)
                    ->where('user_id',$staff->id)
                    ->has('user')
                    ->has('course')
                    ->with('user')
                    ->with('course')
                    ->dd();
//                    ->paginate($this->page_count);

            } else {
                $this->data['certs'] = Certificate_user::orderBy('id','desc')
                    ->where('company_id',$company->id)
                    ->has('user')
                    ->has('course')
                    ->with('user')
                    ->with('course')
                    ->paginate($this->page_count);
            }



            return view('hr.certificate.hr_certificate')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

}
