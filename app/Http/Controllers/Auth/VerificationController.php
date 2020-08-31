<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\CompanyStaff;
use App\Models\Emailcontent;
use App\Models\Otp;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Subscription;
use App\Providers\RouteServiceProvider;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $this->middleware('auth');
//        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }


    public function verify(Request $request, $token)
    {



//        $user = $otp->user;
//        $user->email_verified_at = date('Y-m-d');
//        $user->save();

//        session(['success'=>'Account verified, Kindly Login']);
//        return redirect('login');


        try {
            $data['title'] = 'Setup Company';

            $otp = Otp::where('value',$token)->first();

            if(is_null($otp)){
                session(['error' =>'Email account does not exist']);
                return redirect('home');
            }

            if(is_null($otp->user)){
                session(['error'=>'User record not found or expired']);
                return redirect('home');
            }

            if($otp->user->email_verified_at != null){
                session(['success' =>'Email verified already!, please login to continue']);
                return redirect(route('login'));
            }

            $data['company_staff'] = CompanyStaff::where('user_id',$otp->user->id)->first();
            $data['company'] = $company = $data['company_staff']->company;
            $data['user'] = $otp->user;

            if(isset($_POST) && !empty($_POST))
            {
                $company->color = $request->input('company_color');
                $company->design = $request->input('page_design');
                $company->headline = $request->input('headline');
                $company->body = $request->input('body');
                $company->certificate = $request->input('certificate_type');
                $company->employee_count = $request->input('employee_count');

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $company->logo = 'images/'.$path;
                    }
                }

                $company->save();

                if($company){

                    //verify email
                    $user = $otp->user;
                    $user->email_verified_at = date('Y-m-d');
                    $user->save();

                    //add 14days free trial period to company
                    $subscription = new Subscription();
                    $startdate = date('Y-m-d');
                    $enddate = date('Y-m-d', strtotime(CarbonImmutable::now()->add(14, 'day')));

                    $subscription->company_id = $company->id;
                    $subscription->startdate = $startdate;
                    $subscription->enddate = $enddate;
                    $subscription->save();


                    $url = 'http://' . $company->domain . '.' . config('app.domain');
                    session(['success'=>'Onboarding complete, you can setup your courses here...']);
                    return redirect($url);
                }


            }

            return view('auth.init_setup')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
