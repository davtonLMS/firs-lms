<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\AccessControl;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Device;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Providers\RouteServiceProvider;
use App\ThirdParty\Goservice;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Jenssegers\Agent\Agent;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    // public function showLoginForm(Request $request)
    // {
    //     $data['title'] = 'Login';
    //     $data['loginpage'] = 'yes';
    //     $view = 'auth.firs_login';

    //     $domain_array = explode('.', $request->getHost());
    //     $company = Company::where('custom_domain', $request->getHost())->first();


    //     if (!is_object($company)) {
    //         if (count($domain_array) > 2) {
    //             //sub-domain detected
    //             $sub = $domain_array[0];
    //             if ($sub != 'admin') {
    //                 $company = Company::where('domain', $sub)->first();
    //                 if (!is_object($company)) {
    //                     return redirect(config('app.url'))->with('error', 'Company not found');
    //                 }
    //                 $data['company'] = $company;

    //                 if (is_null($company->design)) {
    //                     $view = 'auth.company.login_default';
    //                 } else {
    //                     $view = 'auth.company.login_' . $company->design;
    //                 }


    //                 //                    return view($view)->with($data);

    //             } else {
    //                 $view = 'auth.login';
    //             }

    //             return view($view)->with($data);
    //         }
    //         return redirect(config('app.url'))->with('error', 'Company not found');
    //     }

    //     if ($company->custom_domain != "") {
    //         $data['company'] = $company;
    //         return view($company->login_view)->with($data);
    //     }

    //     return view($view)->with($data);
    // }
    
    public function showLoginForm(Request $request)
    {
        $data['title'] = 'Login';
        $data['loginpage'] = 'yes';
        $view = 'auth.firs_login';


//        dd(Hash::make('dav@2345nju'));


//        $mail = new Mail;
//        $mail->subject = 'Welcome to ' . getConfig('app.name');
//        $mail->to = 'mahmud.jibril@firs.gov.ng';
////        $mail->to = 'oluwafemikorede@gmail.com';
//        $mail->template = 'signup';
//        $msg = Emailcontent::getContent('welcome-email');
//        $mail->content = $msg;
//        $mail->save();
//        SendEmail::dispatch($mail);


        $company = Company::where('domain', "learning")->first();
        $data['company'] = $company;


        return view($view)->with($data);
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();

        $request->session()->invalidate();

        return $this->loggedOut($request) ?: redirect('/');
    }

    public function login(Request $request)
    {
        $validate = $this->validateLogin($request);

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $emailExist = User::where('email', $request->input('email'))->first();
        if (!is_object($emailExist)) {
            $this->guard()->logout();
            $request->session()->invalidate();
            return redirect('login')->with('error', 'account does not exist!');
        }



        $login = $this->attemptLogin($request);
        if ($login) {
            $user = User::find(Auth::id());
        }

        if ($login) {
            if ($user->email_verified_at == null) {
                return redirect('/logout')->with('error', 'Please verify account first');
            }

            //check if user records in permission_user
            $access = new AccessControl();
            $access->setUserPermissions($user);

            //log user device
            $agent = new Agent();
            $device_type = $agent->isMobile() ? 1 : 2;
            $device = new Device();
            $device->company_id = $user->company_id;
            $device->department_id = $user->department_id;
            $device->user_id = $user->id;
            $device->os = $agent->platform();
            $device->name = $agent->device();
            $device->browser = $agent->browser();
            $device->type = $device_type;
            $device->purpose = 'login';
            $device->save();


            $role = $user->role;
            $company = $user->company;
            $status = $user->status;

            if (is_object($role)) {
                if ($role->slug == 'super-admin') {
                    $url = 'http://' . getConfig('app.admin_domain');
                    return redirect()->to($url);
                }


                if ($role->slug == 'staff' || $role->slug == 'hr') {

                    if (is_object($company)) {
                        //                        dd($company);
                        if (is_object($company->status)) {
                            //                            dd($company->status);
                            if ($company->status->slug == 'inactive') {
                                //                                dd($company->status->slug);
                                $this->guard()->logout();
                                $request->session()->invalidate();
                                return redirect('/')->with('error', 'Access denied. Please contact your HR for further details');
                            }
                        }

                        if ($company->custom_domain != "") {
                            $url = 'http://' . $request->getHost();
                        } else {
                            $url = 'http://' . $company->domain . '.' . config('app.domain');
                        }

                        if (is_object($status)) {
                            //                            dd($status);
                            if ($status->slug == 'inactive') {

                                $this->guard()->logout();
                                $request->session()->invalidate();

                                $url = $url . '/login';
                                return Redirect::to($url)->with('error', 'You do not have access to LMS portal. Please contact the HR');
                            }
                        }



                        if ($role->slug == 'staff') {
                            $url = $url . '/sf/dashboard';
                        } elseif ($role->slug == 'hr') {
                            $url = $url . '/hr/dashboard';
                        }

                        return Redirect::to($url);
                    }
                }
            }

            return $this->sendLoginResponse($request);
        } else {


            session(['error' => 'Invalid email or password!, Please try again']);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        if ($response = $this->authenticated($request, $this->guard()->user())) {
            return $response;
        }

        return redirect($this->redirectPath());
    }
}
