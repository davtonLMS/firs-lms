<?php

namespace App\Http\Controllers;

use Adldap\Laravel\Facades\Adldap;
use App\Exceptions\PageException;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blog_view;
use App\Models\Category;
use App\Models\Company;
use App\Models\Content;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Setting;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class ContentController extends Controller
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
        $this->data['title'] = 'Davton LMS';
    }


    public function info()
    {
        phpinfo();
        exit;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     * @throws PageException
     */
    public function index(Request $request)
    {
        try
        {
//            dd('here');
//            if(isset($_GET['inf'])) {
//                phpinfo();
//                exit;
//            }


//                        Config::set('auth.driver', 'ldap');

//            log(1,"auth driver set");

//            $url = 'http://' . $request->getHost();

//            $search = Adldap::search()->where('uid', '=', 'curie')->get(); //Here uid is DN

//            dd($search);
//            dd($request);

//            $username= 'curie';
//            $password= 'password';
//
////            $login = $this->attemptLogin($request);
////            'uid=%s,dc=example,dc=com'
//            $user_format = env('ADLDAP_USER_FORMAT', 'uid=%s,dc=example,dc=com');
//            //change DN and base dn as per the requirement
//            $userdn = sprintf($user_format, $username);
//
////            $username = 'ou=mathematicians,dc=example,dc=com';
//
//            Adldap::auth()->bind($userdn, $password);
//
////            $users = Adldap::search()->users()->get();
////            dd($users);
//
////            $user = Adldap::search()->users()->where('uid', '=', 'curie')->find($username);
//            $search = Adldap::search()->where('uid', '=', $username)->get();
//            dd($search);
//
//            echo $userdn;
//
////            if (Auth::attempt(['email' => 'ou=mathematicians,dc=example,dc=com', 'password' => $password])) {
////                dd('Login successful 1');
////            } else {
////                dd('password invalid 1');
////            }
//
//
//            if (Adldap::auth()->attempt($userdn, $password, $bindAsUser = true)) {
//                    dd('Login successful');
//                } else {
//                    dd('password invalid');
//                }
//
//
//
//            if(Auth::attempt(['email' => $username, 'password' => $password])){
//                $user = Auth::user();
//                dd("login works!!!");
//            }
//
//            dd($password);
//



            if (($request->getHost() != "davtonlms.com") || ($request->getHost() != "www.davtonlms.com") ){
                    return redirect("/login");
            }

//            if ($request->getHost() == "lms.fcmb.com") {
//                return redirect("/login");
//            }
//
//            if ($request->getHost() == "fcmblms.davtonlms.com") {
//                return redirect("/login");
//            }
//
//            if ($request->getHost() == "lms.providusbank.com") {
//                return redirect("/login");
//            }
//
//            if ($request->getHost() == "providusacademy.davtonlms.com") {
//                return redirect("/login");
//            }
//
//            if ($request->getHost() == "armacademy.davtonlms.com") {
//                return redirect("/login");
//            }


            $this->data['clients'] = Content::where('type','client')->get();
            $this->data['reasons'] = Content::where('type','whydavton')->orderBy('order','asc')->get();
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();
            $this->data['learner_count'] = '50,000';


            return view('site.home')->with($this->data);
//            return view('home.index')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function partner()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();


            return view('site.partner')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function pricing()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();
            $this->data['pricingpage'] = 'yes';

            $plan = Plan::all();
            $plan_array = [];

            foreach ($plan as $item)
            {
                if( $item->annual_cost == 0)
                {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost;
                    $quarter_cost = $item->annual_cost;
                } else {
                    $annual_cost = $item->annual_cost;
                    $biannual_cost = $item->annual_cost / 2;
                    $quarter_cost = $item->annual_cost / 4;
                }

                $array['id'] = $item->id;
                $array['min'] = $item->min_staff;
                $array['max'] = $item->max_staff;
                $array['annual'] = $annual_cost;
                $array['biannual'] = $biannual_cost;
                $array['quarter'] = $quarter_cost;

                array_push($plan_array, $array);
            }

            $this->data['plan'] = json_encode($plan_array);

            return view('site.pricing')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function about()
    {
        try
        {
            return view('site.about')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function team()
    {
        try
        {
            $this->data['team'] = Content::where('type','team')->orderBy('order','asc')->get();

            return view('site.team')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function become()
    {
        try
        {
            return view('site.become')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function terms()
    {
        try
        {
            return view('site.terms')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function corporate()
    {
        try
        {
            return view('site.corporate')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function contact(Request $request)
    {
        try
        {
            $company = $request->tenant;
            if(isset($_POST) && !empty($_POST))
            {

                $validator = Validator::make($request->all(), [
                    'g-recaptcha-response' => 'recaptcha',
                ]);

                if($validator->fails()) {
                    $errors = $validator->errors();
                    $error_msg = $errors->messages()['g-recaptcha-response'][0];
                    return back()->with('error', $error_msg);
                }

                $admin = Setting::getValue('admin_email');

                //send email
                $mail = new Mail;
                $mail->subject = 'Contact Us';
                $mail->to = $admin;
                $mail->company_id = @$company->id;

                $message = "Hello Admin,<br>";
                $message .= "You have a new contact request, see details below...<br><br>";
                $message .= "Subject: ".$request->input('subject')." <br>";
                $message .= "Name: " . $request->input('name') . " <br>";
                $message .= "Email: " . $request->input('email') . " <br>";
                $message .= "Phone: " . $request->input('phone') . " <br>";
                $message .= "Message: ".$request->input('message')." <br>";


                $mail->content = $message;
                $mail->save();

                SendEmail::dispatch($mail);

                return back()->with('success','request sent successfully!');
            }

            return view('site.contact')->with($this->data);

        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function callbackrequest(Request $request)
    {
        try
        {
            $company = $request->tenant;
            $validator = Validator::make($request->all(), [
                'g-recaptcha-response' => 'recaptcha',
            ]);

            if($validator->fails()) {
                $errors = $validator->errors();
                $error_msg = $errors->messages()['g-recaptcha-response'][0];
                return back()->with('error', $error_msg);
            }


                $admin = Setting::getValue('admin_email');

                //send email
                $mail = new Mail;
                $mail->subject = 'Callback Request';
                $mail->to = $admin;
                $mail->company_id = $company->id;

                $message = "Hello Admin,<br>";
                $message .= "You have a new callback request, see details below...<br><br>";
                $message .= "Subject: ".$request->input('subject')." <br>";
                $message .= "Name: " . $request->input('name') . " <br>";
                $message .= "Email: " . $request->input('email') . " <br>";
                $message .= "Phone: " . $request->input('phone') . " <br>";

                $mail->content = $message;
                $mail->save();

                SendEmail::dispatch($mail);

                return back()->with('success','request sent successfully!');


        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function content(Request $request)
    {
        try
        {
            $this->data['contentpage'] = 'yes';
            $company = $request->tenant;

            if(isset($_POST) && !empty($_POST))
            {
                $validator = Validator::make($request->all(), [
                    'g-recaptcha-response' => 'recaptcha',
                ]);

                if($validator->fails()) {
                    $errors = $validator->errors();
                    $error_msg = $errors->messages()['g-recaptcha-response'][0];
                    return back()->with('error', $error_msg);
                }

                $admin = Setting::getValue('admin_email');

                //send email
                $mail = new Mail;
                $mail->subject = 'Course Development Request';
                $mail->to = $admin;
                $mail->company_id = $company->id;

                $message = "Hello Admin,<br>";
                $message .= "A company has just requested for course development, see details below...<br><br>";
                $message .= "Company: ".$request->input('company_name')." <br>";
                $message .= "Contact Name: " . $request->input('fullname') . " <br>";
                $message .= "Contact Email: " . $request->input('email') . " <br>";
                $message .= "Contact Phone: " . $request->input('phone') . " <br>";
                $message .= "Nature of Content: ".ucfirst($request->input('type'))." <br>";


                $mail->content = $message;
                $mail->save();

                SendEmail::dispatch($mail);

                return back()->with('success','request sent successfully!');
            }

            return view('site.content')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function companies()
    {
        try
        {
            $this->data['testimony'] = Content::where('type','testimony')->orderBy('order','asc')->get();

            return view('site.companies')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }

    public function blog()
    {
        try
        {
            $this->data['blogs'] = Blog::orderBy('id','desc')->with('views')->has('category')->paginate($this->page_count);
            $this->data['featured'] = Blog::where('featured','1')->with('views')->has('category')->first();
            $this->data['category'] = Category::where('group','blog')->get();

            return view('site.blog')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function blogdetail($slug)
    {
        try
        {
            $this->data['blog'] = $blog = Blog::where('slug',$slug)->with('views')->has('category')->first();

            if(is_object($this->data['blog'] ))
            {
                $this->data['allblogs'] = Blog::where('slug','!=',$slug)->where('category_id',$blog->category_id)->orderBy('id','desc')->has('category')->paginate(2);
                $this->data['videos'] = $blog->videos;
                $this->data['blog_id'] = $blog->id;

            } else {
                session(['error'=>'Blog does not exist']);
                return back();
            }

            $this->data['blogpage'] = 'yes';

            //log view
            $blogview = new Blog_view();
            $blogview->blog_id = $blog->id;
            if(Auth::check())
                $blogview->user_id = Auth::id();
            $blogview->save();


            return view('site.blogdetail')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }

    }
}
