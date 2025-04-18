<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Access;
use App\Models\Access_user;
use App\Models\Card;
use App\Models\Country;
use App\Models\Coursedev;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Setting;
use App\Models\State;
use App\Models\Subscription;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

//use Illuminate\Validation\Validator;

class SettingController extends Controller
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
        $this->data['pagename'] = 'setting';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function admins(Request $request)
    {
        try {
            $this->data['user'] = Auth::user();
            $this->data['pagename'] = 'admins';
            $this->data['admins'] = User::where('role_id', Role::getId('admin'))
                ->where('id','!=',Auth::id())
                ->get();

            return view('company_admin.setting.admins')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function adminsAdd(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'admins';
            $this->data['access'] = Access::where('type','admin')->get();

            return view('company_admin.setting.admins_add')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function adminsSave(Request $request)
    {
        try {

             $password = uniqid();

             $email = $request->input('email');
             $is_exist = User::where('email',$email)->first();

             if(is_object($is_exist))
             {
               return redirect('admins')->with('error','User exist already!');
             }
                 //add hr
                 $user = new User();
                 $user->role_id = Role::getId('admin');
                 $user->phone = time();
                 $user->firstname = $request->input('firstname');
                 $user->email = $email;
                 $user->password = Hash::make($password);
                 $user->email_verified_at = date('Y-m-d');
                 $user->save();

                 if($user){
                     //attach user to access paths
                     $access_ids = $request->input('access_id');

                     foreach ($access_ids as $aci)
                     {
                         $access_user = new Access_user();
                         $access_user->user_id = $user->id;
                         $access_user->access_id = $aci;
                         $access_user->save();
                     }


                     //send email
                     $mail = new Mail;
                     $mail->subject = 'Welcome to '.getConfig('app.name');
                     $mail->to = $user->email;

                     $url = 'https://admin.' . config('app.domain') . '/login';

                     $msg = Emailcontent::getContent('add-hr');
                     $msg = str_replace('{{name}}', $user->firstname, $msg);
                     $msg = str_replace('{{email}}', $user->email, $msg);
                     $msg = str_replace('{{password}}', $password, $msg);
                     $msg = str_replace('{{url}}', $url, $msg);
                     $msg = str_replace('{{login}}', $url, $msg);


                     $mail->content = $msg;
                     $mail->save();

                     SendEmail::dispatch($mail);
                 }

                return redirect('admins')->with('success','Admin added successfully');

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function adminProfile(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['pagename'] = 'admins';
            $this->data['user'] = Auth::user();

            $this->data['country'] = Country::all();
            $this->data['state'] = State::all();

            return view('company_admin.setting.admin_profile')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function adminProfileSave(Request $request)
    {
        try {
            $company = $request->tenant;

            $user = Auth::user();
            $user->phone = $request->input('phone');
            $user->country_id = $request->input('country_id');
            $user->state_id = $request->input('state_id');
            $user->lga = $request->input('lga');
            $user->address = $request->input('address');
            $user->save();

            session(['success'=>'Profile edited!']);
            return back();


        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

}
