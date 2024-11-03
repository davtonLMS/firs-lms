<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Otp;
use App\Models\Role;
use App\Providers\RouteServiceProvider;
use App\Rules\Captcha;
use App\User;

use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
//use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

//use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    public function signup()
    {
        try {
            $data['title'] = 'Signup';

            $data['signuppage'] = 'yes';
            $data['google_recaptcha_key'] = config('app.GOOGLE_RECAPTCHA_KEY');

            return view('auth.register')->with($data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {


        return Validator::make($data, [
            'name' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'domain' => ['required', 'single_word'],
            'g-recaptcha-response' => new Captcha(),
        ]);


        //        $messages = [
        //            'email.required' => 'The email is required.',
        //            'email.email' => 'The email needs to have a valid format.',
        //            'email.exists' => 'The email is not registered in the system.',
        //        ];
        //
        //
        //        $validator = Validator::make($data, [
        //            'name' => ['required', 'string', 'max:30'],
        //            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        //            'password' => ['required', 'string', 'min:6','confirmed'],
        //            'domain' => ['required','single_word'],
        //            'g-recaptcha-response' => new Captcha(),
        //
        //        ], $messages);
        //
        //
        //        if ($validator->fails()) {
        //
        //            $errors = $validator->errors();
        //
        //            if($errors->has('g-recaptcha-response') == true){
        //                $error_msg = $errors->first('g-recaptcha-response');
        //            }
        //
        //
        //            if($errors->has('email') == true){
        //                $error_msg = $errors->first('email');
        //            }
        //
        //            if($errors->has('domain') == true){
        //                $error_msg = 'Sub domains only allows the use of a single word';
        //            }
        //
        //            if($errors->has('password') == true){
        //                $error_msg = $errors->first('password');
        //            }
        //
        //
        //            if($errors->has('name') == true){
        //                $error_msg = $errors->first('name');
        //            }
        //
        //            session(['error' =>$error_msg]);
        ////            return $validator;
        //        }
        //
        //        return $validator;
    }


    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {

        $company_name = $data['company_name'];
        $names = explode("@", $data['email']);

        if (count($names) == 1) {
            $msg = "Valid email required!";
            session(['error' => $msg]);
            return back();
        }


        $bannedName = array("gmail.com", "yahoo.com", "outlook.com", "hotmail.com");
        if (in_array($names[1], $bannedName)) {
            $msg = "Company registered email required! " . $names[1] . " not allowed ";
            session(['error' => $msg]);
            return back();
        }


        $slug = Str::slug($company_name);

        $is_company_exist = Company::where('slug', $slug)->first();
        $is_user_exist = User::where('phone', $data['phone'])->first();

        if (is_object($is_company_exist)) {
            session(['error' => 'Company already exists!, please create a new one']);
            return back();
        }

        if (is_object($is_user_exist)) {
            session(['error' => 'User already exists!, please create a new one']);
            return redirect('signup');
        }

        $insert = User::create(
            [
                'email' => $data['email'],
                'firstname' => $data['name'],
                'phone' => $data['phone'],
                'role_id' => Role::getId('hr'),
                'password' => Hash::make($data['password']),
            ]
        );



        if ($insert) {

            //setup company
            $company = new Company();
            $company->name = $company_name;
            $company->slug = $slug;
            $company->email = $data['email'];
            $company->phone = $data['phone'];
            $company->domain = strtolower($data['domain']);
            $company->save();


            //attach user to company
            $insert->company_id = $company->id;
            $insert->save();


            $verify_token = time() . $insert->id;
            $otp = new Otp();
            $otp->value = $verify_token;
            $otp->user_id = $insert->id;
            $otp->save();

            try {
                //send email
                $mail = new Mail;
                $mail->subject = 'Welcome to ' . getConfig('app.name');
                $mail->to = $data['email'];
                $mail->company_id = $company->id;
                $mail->template = 'signup';
                $verify_link = url('email/verify', $verify_token);
                $user_name =  $data['name'];

                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->url != "") {
                    $loginUrl = $company->url . '/login';
                }


                $msg = Emailcontent::getContent('welcome-email');
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{verifylink}}', $verify_link, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);

                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);
                //code...
            } catch (\Throwable $e) {
                //throw $th;
                dd($e->getMessage());
            }
        }

        session(['success' => 'Great to have you on board. An email has been sent to you for verification.']);

        return $insert;
    }

    public function register(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'domain' => ['required', 'single_word'],
            'g-recaptcha-response' => new Captcha(),
        ], [
            'email.required' => 'The email is required.',
            'email.email' => 'The email needs to have a valid format.',
            'email.exists' => 'The email is not registered in the system.',
            'name.required' => 'Name is required.',
            'name.max' => 'Name must have a maximum of 30 characters.',
        ]);
        if ($validate->fails()) {
            $errors = $validate->errors();

            if ($errors->has('g-recaptcha-response') == true) {
                $error_msg = $errors->first('g-recaptcha-response');
            }

            if ($errors->has('email') == true) {
                $error_msg = $errors->first('email');
            }

            if ($errors->has('domain') == true) {
                $error_msg = 'Sub domains only allows the use of a single word';
            }

            if ($errors->has('password') == true) {
                $error_msg = $errors->first('password');
            }


            if ($errors->has('name') == true) {
                $error_msg = $errors->first('name');
            }


            return back()->with('error', $error_msg)->withInput();
        }



        event(new Registered($user = $this->create($request->all())));

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        return $request->wantsJson()
            ? new Response('', 201)
            : redirect($this->redirectPath());
    }
}
