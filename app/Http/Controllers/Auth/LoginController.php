<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $domain_array = explode('.', $request->getHost());

        if(count($domain_array) > 2){
            //sub-domain detected
            $sub = $domain_array[0];
            if($sub != 'admin')
            {
                $company = Company::where('domain', $sub)->first();
                if(!is_object($company)){
                    session(['error'=>'Company not found']);
                    return redirect(config('app.url'));
                }
                $data['company'] = $company;
                $view = 'auth.company.login_' . $company->design;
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
        // echo json_encode($request->all());exit;
        $validate = $this->validateLogin($request);

        dd($request);
        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }


        $login = $this->attemptLogin($request);
        if($login) {

            $user = Auth::user();

            if($user->email_verified_at == null) {
                session(['error'=>'Please verify account first']);
                \Auth::logout();
                return redirect('/login');
            }

            $role = $user->role;

            if(is_object($role)){
                if($role->slug == 'super-admin'){
                        return redirect()->to('http://admin.'.getConfig('app.domain'));
                }

                if($role->slug == 'staff'){
                    if(is_object($user->status)){
                        if($user->status->slug == 'inactive'){
                            session(['error'=>'You do not have access to LMS portal. Please contact the HR']);
                            \Auth::logout();
                            return redirect('/login');
                        }
                    }
                }

                if($role->slug == 'hr'){
                    $this->redirectTo = 'hr/dashboard';
                } else {
                    $this->redirectTo = 'staff/dashboard';
                }
            }




            session(['success'=>'Login successful']);

            return $this->sendLoginResponse($request);
        } else {

            session(['error' =>'Unable to login!, Please try again']);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }
}
