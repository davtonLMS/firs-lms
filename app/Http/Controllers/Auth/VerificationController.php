<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Emailcontent;
use App\Models\Otp;
use App\Models\Mail;
use App\Models\Role;
use App\Providers\RouteServiceProvider;
use App\User;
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

        $user = $otp->user;
        $user->email_verified_at = date('Y-m-d');
        $user->save();

        session(['success'=>'Account verified, Kindly Login']);
        return redirect('login');
    }
}
