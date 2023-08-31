<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\AccessControl;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Device;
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


    public function showLoginForm(Request $request)
    {
        $data['title'] = 'Login';
        $data['loginpage'] = 'yes';
        $view = 'auth.login';

//        if(isset($_GET['kore'])){
//            phpinfo(); //
//            exit;
//        }

//        dd(config('database.connections.mysql.database'));

        $domain_array = explode('.', $request->getHost());


        if ($request->getHost() == "lms.fcmb.com") {

            $company = Company::where('domain', "fcmblms")->first();
            if(!is_object($company)){
                return redirect(config('app.url'))->with('error','Company not found');
            }
            $data['company'] = $company;
            return view('auth.login_fcmb')->with($data);
        }

        if ($request->getHost() == "lms.providusbank.com") {



            $company = Company::where('domain', "providusacademy")->first();
            if(!is_object($company)){
                return redirect(config('app.url'))->with('error','Company not found');
            }

            $data['company'] = $company;

//            if(is_null($company->design)){
            $view = 'auth.company.login_providus';
//            } else {
//                $view = 'auth.company.login_' . $company->design;
//            }

            return view($view)->with($data);
        }


        if(count($domain_array) > 2){
            //sub-domain detected
            $sub = $domain_array[0];
            if($sub != 'admin')
            {
                $company = Company::where('domain', $sub)->first();
                if(!is_object($company)){
                    return redirect(config('app.url'))->with('error','Company not found');
                }
                $data['company'] = $company;

                if(is_null($company->design)){
                    $view = 'auth.company.login_default';
                } else {

                    $view = 'auth.company.login_' . $company->design;
                }

            }
        }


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

        if ($request->getHost() == "lms.providusbank.com") {

            //check if user exists
            $userExist = User::where("email",$request->input('email'))->first();

            if(is_object($userExist)){
                //user exists on db, login normally
//                $emailExist = User::where('email',$request->input('email'))->first();
                $login = $this->attemptLogin($request);
                if($login) {
                    $user = User::find(Auth::id());
                }


            } else {

                return redirect('login')->with('error',"Unable to login");
                //user does not exist, try login with AD

//                $company = Company::where('domain','providusacademy')->first();
//                $payload['company_id'] = $company->id;
//                $payload['username'] = $request->input('email');
//                $payload['password'] = $request->input('password');
//
//                $service = new Goservice();
//                $response = $service->loginWithAD($payload, 'ldap/login');
//
//                if($response->status == false){
//                    return redirect('login')->with('error',$response->message);
//                }
//
//                $login = true;
//                Auth::loginUsingId($response->data->user_id);
//                if($login) {
//                    $user = User::find(Auth::id());
//                }
//
//                if($user->password == ""){
//                    //update user password
//                    $user->company_id = $company->id;
//                    $user->password = Hash::make($request->input('password'));
//                    $user->save();
//                }
            }



        } else {

            $emailExist = User::where('email',$request->input('email'))->first();

            if(!is_object($emailExist)){
                $this->guard()->logout();
                $request->session()->invalidate();
                return redirect('login')->with('error','account does not exist!');
            }

            if(isset($_GET['mlogin'])){
                if($_GET['mlogin'] == "mlogin"){
                    $user = User::find(Auth::id());
                    $login = true;
                }
            } else {
                $login = $this->attemptLogin($request);
                if($login) {
                    $user = User::find(Auth::id());
                }
            }


        }



        if($login) {
//            $user = User::find(Auth::id());

            if($user->email_verified_at == null) {
                return redirect('/logout')->with('error','Please verify account first');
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


            if(is_object($role)){
                if($role->slug == 'super-admin'){
                    return redirect()->to('http://admin.'.getConfig('app.domain'));
                }


                if($role->slug == 'staff' || $role->slug == 'hr'){

                    if(is_object($company)){
                        if(is_object($company->status)){
                            if($company->status->slug == 'inactive'){
                                $this->guard()->logout();
                                $request->session()->invalidate();
                                return redirect('/')->with('error','Access denied. Please contact your HR for further details');
                            }
                        }

                        if ($request->getHost() == "lms.fcmb.com") {
                            $url = 'http://' . $request->getHost();
                        }

                        if ($request->getHost() == "lms.providusbank.com") {
                            $url = 'http://' . $request->getHost();
                        } else {
                            $url = 'http://' . $company->domain . '.' . config('app.domain');
                        }


                        if(is_object($status)){
                            if($status->slug == 'inactive'){

                                $this->guard()->logout();
                                $request->session()->invalidate();

                                $url = $url . '/login';
                                return Redirect::to($url)->with('error','You do not have access to LMS portal. Please contact the HR');
                            }
                        }



                        if($role->slug == 'staff'){
                             return Redirect::to($url . '/sf/dashboard');
                        } elseif ($role->slug == 'hr'){
                            $url = $url . '/hr/dashboard';
                        }
                        return Redirect::to($url);

                    }
                }

            }

            return $this->sendLoginResponse($request);
        } else {

            session(['error' =>'Invalid email or password!, Please try again']);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }


    public function masterLogin(Request $request)
    {
        $validate = $this->validateLogin($request);


        $emailExist = User::where('email',$request->input('email'))->first();

        if(!is_object($emailExist)){
            $this->guard()->logout();
            $request->session()->invalidate();
            return redirect('login')->with('error','account does not exist!');
        }

        $user = User::find(Auth::id());



        if($user) {
//            $user = User::find(Auth::id());

            if($user->email_verified_at == null) {
                return redirect('/logout')->with('error','Please verify account first');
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


            if(is_object($role)){
                if($role->slug == 'super-admin'){
                    return redirect()->to('http://admin.'.getConfig('app.domain'));
                }


                if($role->slug == 'staff' || $role->slug == 'hr'){

                    if(is_object($company)){
                        if(is_object($company->status)){
                            if($company->status->slug == 'inactive'){
                                $this->guard()->logout();
                                $request->session()->invalidate();
                                return redirect('/')->with('error','Access denied. Please contact your HR for further details');
                            }
                        }

                        if ($request->getHost() == "lms.fcmb.com") {
                            $url = 'http://' . $request->getHost();
                        }

                        if ($request->getHost() == "lms.providusbank.com") {
                            $url = 'http://' . $request->getHost();
                        } else {
                            $url = 'http://' . $company->domain . '.' . config('app.domain');
                        }


                        if(is_object($status)){
                            if($status->slug == 'inactive'){

                                $this->guard()->logout();
                                $request->session()->invalidate();

                                $url = $url . '/login';
                                return Redirect::to($url)->with('error','You do not have access to LMS portal. Please contact the HR');
                            }
                        }



                        if($role->slug == 'staff'){
                            return Redirect::to($url . '/sf/dashboard');
                        } elseif ($role->slug == 'hr'){
                            $url = $url . '/hr/dashboard';
                        }
                        return Redirect::to($url);

                    }
                }

            }

            return $this->sendLoginResponse($request);
        } else {

            session(['error' =>'Invalid email or password!, Please try again']);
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
