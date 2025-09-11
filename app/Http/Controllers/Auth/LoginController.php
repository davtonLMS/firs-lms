<?php

namespace App\Http\Controllers\Auth;

use Adldap\Laravel\Facades\Adldap;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Device;
use App\Models\User_company;
use App\Services\MailerService;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Jenssegers\Agent\Agent;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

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

    // public function showLoginForm(Request $request)
    // {
    //     $data['title'] = 'Login';
    //     $data['loginpage'] = 'yes';
    //     $view = 'auth.login';

    //     // if (Auth::check()  && $path = $request->get('path')) {
    //     //     $url = 'https://' . $request->getHost();
    //     //     $url += $path;

    //     //        dd(Hash::make('dav@2345nju'));

    //     $domain_array = explode('.', $request->getHost());
    //     $company = Company::where('custom_domain', $request->getHost())->first();

    //     //        $mail = new Mail;
    //     //        $mail->subject = 'Welcome to ' . getConfig('app.name');
    //     //        $mail->to = 'mahmud.jibril@firs.gov.ng';
    //     ////        $mail->to = 'oluwafemikorede@gmail.com';
    //     //        $mail->template = 'signup';
    //     //        $msg = Emailcontent::getContent('welcome-email');
    //     //        $mail->content = $msg;
    //     //        $mail->save();
    //     //        SendEmail::dispatch($mail);

    //                 if (is_null($company->design) || $company->design == "") {
    //                     $view = 'auth.company.login_default'; //
    //                 } else {
    //                     $view = 'auth.company.login_' . $company->design;
    //                 }
    //             } else {
    //                 $view = 'auth.login';
    //             }

    //             return view($view)->with($data);
    //         }

    //         return view($view)->with($data);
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

    public function ldapLogin($username, $password)
    {

        $user = Adldap::search()->users()->find('einstein');

        // dd($user);

        if ($user && $user->authenticate($password)) {
            // User is authenticated via LDAP
            $localUser = User::where('email', $user->getEmail())->first();

            if (!is_object($localUser)) {
                // Create a new user in the DB, mark them as an LDAP user
                //                $companyName = $user->getAttribute('company');
                $companyName = $user->getAttribute('company') ? $user->getAttribute('company')[0] : 'N/A';


                $company = Company::where('name', $companyName)->first();
                $companyID = 0;
                if (is_object($company)) {
                    $companyID = $company->id;
                }
                $localUser = User::create([
                    'name' => $user->getDisplayName(),
                    'email' => $user->getEmail(),
                    'company_id' => $companyID,
                    'source' => 'ldap', // Mark as LDAP user
                    // Add other necessary user fields
                ]);
            }

            Auth::login($localUser);

            //            Auth::login($user);

            //            $userModel = User::find(Auth::id());
            //            return redirect()->route('dashboard'); // Redirect to your dashboard or home page
            return true;
        }

        return false;
    }

    public function login(Request $request)
    {
        //$validate = $this->validateLogin($request);


        // dd($request->all());

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $host = request()->getHost();
        $subDomain = explode('.', $host)[0];
        $company = Company::where('domain', $subDomain)->first();
        if (!is_object($company)) {
            $company = Company::where('custom_domain', $host)->first();
        }

        $login = false;
        $isTrialSubscriptionExpired = $this->checkPlanAndExpiry($company);
        $password = $request->input('password');


        if ($isTrialSubscriptionExpired) {
            // send email to reaching out email info@davtonlearn.com

            $mailService = app(MailerService::class);
            $mailService->sendTrialExpiryEmailToHR($company);

            return redirect('login')->with('error', 'Your free trial has expired.');
        }

        if (is_object($company)) {

            if ($company->login == "") {
                $emailExist = User::where('email', $request->input('email'))->first();
                if (!is_object($emailExist)) {
                    $this->guard()->logout();
                    $request->session()->invalidate();
                    return redirect('login')->with('error', 'account does not exist!');
                }

                if (!$this->passwordMatch($emailExist->password, $password)) {
                    return redirect('login')->with(['error' => 'Invalid password!, Please try again']);
                }

                $login = $this->attemptLogin($request);
            }

            if ($company->login == "ad") {
                $login = $this->ldapLogin($request->input('email'), $request->input('password'));
            }

            if ($company->login == "zoho") {
                session(['zoho_login_email' => $request->email]);
                return redirect()->route('login.zoho', ['company_id' => $company->id]);
            }
        } else {
            $emailExist = User::where('email', $request->input('email'))->first();
            if (!is_object($emailExist)) {
                $this->guard()->logout();
                $request->session()->invalidate();
                return redirect('login')->with('error', 'account does not exist!');
            }

            if ($emailExist && !$this->passwordMatch($emailExist->password, $password)) {
                return redirect('login')->with(['error' => 'Invalid password!, Please try again']);
            }


            $login = $this->attemptLogin($request);
        }



        if ($login) {
            $user = User::find(Auth::id());
            //            dd($user);

            if ($user->email_verified_at == null) {
                return redirect('/logout')->with('error', 'Please verify account first');
            }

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
                    return redirect()->to('http://admin.' . getConfig('app.domain'));
                }

                //if subDomain is compadmin
                //check if user has a record inside user_Company model
                //if user does, redirect user to either a new sub-domain or admin sub with only the companies
                //attached showing

                $domain_array = explode('.', $request->getHost());
                if (count($domain_array) > 2) {
                    // dd($domain_array);
                    //sub-domain detected
                    $sub = $domain_array[0];
                    if ($sub == 'compadmin') {
                        $userCompany = User_company::where('user_id', $user->id)->first();
                        // dd($userCompany);
                        if (!is_object($userCompany)) {
                            $this->guard()->logout();
                            $request->session()->invalidate();
                            return redirect('/login')->with('error', 'Access denied. Please contact your DavtonLMS for further details');
                        }

                        return redirect()->to('http://compadmin.' . getConfig('app.domain'));
                    }
                }


                if ($role->slug == 'staff' || $role->slug == 'hr') {

                    if (is_object($company)) {
                        if (is_object($company->status)) {
                            if ($company->status->slug == 'inactive') {
                                $this->guard()->logout();
                                $request->session()->invalidate();
                                return redirect('/')->with('error', 'Access denied. Please contact your HR for further details');
                            }
                        }

                        if ($company->custom_domain != "") {
                            $url = 'https://' . $request->getHost();
                        } else {
                            $url = 'https://' . $company->domain . '.' . config('app.domain');
                        }

                        if (is_object($status)) {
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


    protected function checkPlanAndExpiry($company)
    {
        if (is_object($company)) {
            $currentPlan = $company->currentExpiredSubscription();

            if (!$currentPlan || !$currentPlan->plan) {
                return false;
            }

            $compSubPlan = $currentPlan->plan;

            $isFreeTrial = strtolower($compSubPlan->name) === 'manual';

            $expiryDate = Carbon::parse($currentPlan->enddate);
            $today = Carbon::today();

            // Check if free trial has expired
            $isFreeTrialExpired = $expiryDate->lessThanOrEqualTo($today);

            if ($isFreeTrial && $isFreeTrialExpired) {
                return true;
            }
        }

        return false;
    }

    protected function passwordMatch($hashPassword, $password)
    {
        return Hash::check($password, $hashPassword);
    }
}
