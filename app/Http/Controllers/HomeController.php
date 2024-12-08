<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        $company = Company::find($user->company_id);

        if(is_object($user->role)){
            $role = $user->role;

            $url = 'http://' . config('app.domain');

//             if ($request->getHost() == "lms.fcmb.com"){
//                 if($role->slug == 'staff'){
//                     $url = 'https://' . $request->getHost() . '/sf/dashboard';
//                 } elseif ($role->slug == 'hr'){
//                     $url = 'https://' . $request->getHost() . '/hr/dashboard';
//                 }
//                 return Redirect::to($url);
//             }

            if($role->slug == 'staff'){
                $url = 'https://' . $company->domain . '.' . config('app.domain') . '/sf/dashboard';
            } elseif ($role->slug == 'hr'){
                $url = 'https://' . $company->domain . '.' . config('app.domain') . '/hr/dashboard';
            }
            return Redirect::to($url);

        }
    }
}
