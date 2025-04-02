<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\CreateWebinarMicrosoft;
use App\Jobs\CreateWebinarZoom;
use App\Jobs\SendEmail;
use App\Models\Blog;
use App\Models\Blogvideo;
use App\Models\Category;
use App\Models\Company;
//use App\Models\Company_staff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Department;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
use App\Models\Webinar;
use App\Models\Webinar_attendee;
use App\Models\Webinar_hr;
use App\Models\Webinar_register;
use App\ThirdParty\Microsoft;
use App\ThirdParty\Zoom;
use App\User;
//use http\Cookie;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use Validator;
//use Symfony\Component\HttpFoundation\Cookie;

class WebinarController extends Controller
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
        $this->data['pagename'] = 'webinar';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function gettoken()
    {
        // Initialize the OAuth client
        $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => config('teams.OAUTH_APP_ID'),
            'clientSecret'            => config('teams.OAUTH_APP_PASSWORD'),
            'redirectUri'             => config('teams.OAUTH_REDIRECT_URI'),
            'urlAuthorize'            => config('teams.OAUTH_AUTHORITY').config('teams.OAUTH_AUTHORIZE_ENDPOINT'),
            'urlAccessToken'          => config('teams.OAUTH_AUTHORITY').config('teams.OAUTH_TOKEN_ENDPOINT'),
            'urlResourceOwnerDetails' => '',
            'scopes'                  => config('teams.OAUTH_SCOPES')
        ]);


        $authUrl = $oauthClient->getAuthorizationUrl();

        // Save client state so we can validate in callback
        session(['oauthState' => $oauthClient->getState()]);

        // Redirect to AAD signin page
        return redirect()->away($authUrl);
    }

    public function index(Request $request)
    {
        try
        {

            if(isset($_GET['code']))
            {
                if(isset($_COOKIE['webinar_id']))
                {
                    $webinar_id = $_COOKIE['webinar_id'];
                    setcookie("webinar_id", "", time() - 3600);

                    $team = new Microsoft();
                    $authorization_code = $request->query('code');
                    $accessToken = $team->getAccessToken($authorization_code);

                    if($accessToken)
                    {
                        $webinar = Webinar::find($webinar_id);
                        $meeting = $team->createAMeeting($webinar);
                        $webinar->link = $meeting->joinUrl;
                        $webinar->response = serialize($meeting);
                        $webinar->save();

                        session(['success'=>'Webinar created']);
                        return redirect('webinar');
                    }
                }
            }


            $this->data['title'] = 'Manage Webinar';
            $this->data['medium'] = Category::where('group','webinar')->get();

            if((count($_GET) > 0) && !isset($_GET['code'])) {


                if(isset($_GET['med']) && $_GET['med'] != "")
                {

                    $this->data['webinar'] = Webinar::where('category_id',$_GET['med'])
                        ->orderBy('id','desc')
                        ->paginate($this->page_count);

                } elseif(isset($_GET['sd']) && isset($_GET['ed'])) {
                    $fromDate = $_GET['sd'];
                    $toDate = $_GET['ed'];
                    $participants = $_GET['pp'];

                    $this->data['webinar'] = Webinar::whereBetween('created_at',[$fromDate, $toDate])
                        ->where('participants',$participants)
                        ->orderBy('id','desc')
                        ->paginate($this->page_count);
                }

            } else {
                $this->data['webinar'] = Webinar::orderBy('id','desc')->paginate($this->page_count);
            }

            $hr_roleid = Role::getId('hr');
            $this->data['hr'] = User::where('role_id',$hr_roleid)->get();

            $this->data['webinarpage'] = 'yes';

            return view('admin.webinar.webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function add(Request $request)
    {
        try
        {

            $slug = Str::slug($request->input('name'));
            $medium = $request->input('medium');
            $company = $request->tenant;

            $category = Category::where('slug',$medium)->first();

            $category_id = is_object($category) ? $category->id : null;

            $is_exist = Webinar::where('slug',$slug)->first();

            $date = date('Y-m-d', strtotime($request->input('date')));
            $start_time = date('H:i:s', strtotime($request->input('start_time')));
            $end_time = date('H:i:s', strtotime($request->input('end_time')));
            $period = $start_time.' - '.$end_time;

            if(!is_object($is_exist)){

                if($request->input('free_webinar') == 'yes')
                {
                    //get all hrs
                    $cost = 0;
                } else {
                    $cost = $request->input('cost');
                }



                $webinar = new Webinar();
                $webinar->name = $request->input('name');
                $webinar->slug = $slug;
                $webinar->user_id = Auth::id();
                $webinar->category_id = $category_id;
                $webinar->link = $request->input('link');
                $webinar->tags = $request->input('tag');
                $webinar->date = $date;
                $webinar->start_time = $start_time;
                $webinar->end_time = $end_time;
                $webinar->participants = $request->input('participants');
                $webinar->cost = $cost;
                $webinar->description = $request->input('description');
                $webinar->speaker = $request->input('speaker');
                $webinar->speaker_bio = $request->input('speaker_bio');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $webinar->image = 'images/'.$path;
                    }
                }

                $webinar->save();

                if($webinar)
                {
                    //map hrs to webinar
                    if($request->input('send_to_all') == 'yes')
                    {
                        //get all hrs
                        $all_hrs = User::where('role_id',Role::getId('hr'))
                            ->whereNotNull('company_id')
                            ->get();
                    } else {
                        $all_hrs = User::whereIn('id', $request->input('hr'))
                            ->whereNotNull('company_id')
                            ->get();
                    }

                    $email_notification = Email_notification::getId('assign-webinar');
                    $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


                    $loginUrl = 'https://'. config('app.domain') . '/login';


                    foreach ($all_hrs as $item_hr)
                    {
                        $webinar_hr = new Webinar_hr();
                        $webinar_hr->webinar_id = $webinar->id;
                        $webinar_hr->company_id = $item_hr->company_id;
                        $webinar_hr->user_id = $item_hr->id;
                        $webinar_hr->save();

                        $msg = Emailcontent::getContent('webinar-to-hr');
                        $msg = str_replace('{{name}}', $webinar->name, $msg);
                        $msg = str_replace('{{date}}', $webinar->date, $msg);
                        $msg = str_replace('{{time}}', $period, $msg);
                        $msg = str_replace('{{participants}}', $webinar->participants, $msg);
                        $msg = str_replace('{{login}}', $loginUrl, $msg);

                        $mail = new Mail;
                        $mail->subject = 'New Webinar';
                        $mail->to = $item_hr->email;
                        $mail->company_id = $item_hr->company_id;
                        $mail->user_id = $item_hr->id;
                        $mail->email_notification_id = $email_notification_id;
                        $mail->content = $msg;
                        $mail->save();

                        SendEmail::dispatch($mail);
                    }


                    if(is_object($category)){
                        switch ($medium){
                            case 'zoom':
                                CreateWebinarZoom::dispatch($webinar);
                                return redirect('webinar')->with('success','Webinar Created');
                                break;

                            case 'microsoft-team':
                                setcookie("webinar_id", $webinar->id, time() + 5);
                                $team = new Microsoft();
                                $team->authorizeToken();
                                break;
                        }
                    }
                }

            } else {
                return redirect('webinar')->with('success','Webinar Exists!');
            }

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function edit(Request $request)
    {
        try
        {

            $slug = Str::slug($request->input('name'));
            $webinar_id = $request->input('webinar_id');

            $date = date('Y-m-d', strtotime($request->input('date')));
            $start_time = date('H:i:s', strtotime($request->input('start_time')));
            $end_time = date('H:i:s', strtotime($request->input('end_time')));
            $period = $start_time.' - '.$end_time;


                if($request->input('free_webinar') == 'yes')
                {
                    //get all hrs
                    $cost = 0;
                } else {
                    $cost = $request->input('cost');
                }



                $webinar = Webinar::find($webinar_id);
                $webinar->name = $request->input('name');
                $webinar->slug = $slug;
                $webinar->user_id = Auth::id();
//                $webinar->category_id = $category_id;
                $webinar->link = $request->input('link');
                $webinar->tags = $request->input('tag');
                $webinar->date = $date;
                $webinar->start_time = $start_time;
                $webinar->end_time = $end_time;
                $webinar->participants = $request->input('participants');
                $webinar->cost = $cost;
                $webinar->description = $request->input('description');
                $webinar->speaker = $request->input('speaker');
                $webinar->speaker_bio = $request->input('speaker_bio');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $webinar->image = 'images/'.$path;
                    }
                }

                $webinar->save();

                if($webinar)
                {
                    return redirect('webinar')->with('success','Webinar saved!');
                }

        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function graphcallback(Request $request)
    {
        return redirect('webinar');
    }

    public function gethrs(Request $request)
    {
        try
        {

            $users = User::all();

            $data['status'] = true;
            $data['data'] = $users;

            return response()->json($data, 200);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function registrants(Request $request,string $webinar_slug)
    {
        try
        {
            $validator = Validator::make(['webinar_slug' => $webinar_slug], [
                'webinar_slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $errorString = implode(",",$validator->messages()->all());
                $error_data['status'] = false;
                $error_data['msg'] = $errorString;

                return redirect('webinar')->with('error', $errorString);
            }

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('webinar')->with('error','Medium record not found!');
            }

            $this->data['slug'] = $webinar_slug;
            $this->data['regs'] = Webinar_register::where('webinar_id',$webinar->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('admin.webinar.webinar_registrants')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function getRegistrants(Request $request,string $webinar_slug)
    {
        try
        {

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('webinar')->with('success','Record not found!');
            }


            if($webinar->medium->slug == 'zoom')
            {
                $zoom = new Zoom();
                $response = $zoom->registrants($webinar);

                if(is_object($response))
                {
                    if(is_array($response->registrants))
                    {
                        foreach ($response->registrants as $item)
                        {
                            $is_exist = Webinar_register::where('email',$item->email)
                                ->where('webinar_id',$webinar->id)
                                ->first();

                            if(!is_object($is_exist))
                            {
                                //record does not exist, save
                                $user_exist = User::where('email',$item->email)->first();

                                $webinar_register = new Webinar_register();
                                $webinar_register->webinar_id = $webinar->id;
                                $webinar_register->user_id = is_object($user_exist) ? $user_exist->id : '';
                                $webinar_register->firstname = $item->first_name;
                                $webinar_register->lastname = $item->last_name;
                                $webinar_register->email = $item->email;
                                $webinar_register->registered_date = $item->create_time;
                                $webinar_register->save();
                            }
//                        if()
                        }
                    }
                }
            } else {
                //get registrants for microsoft team
            }

            return redirect('webinar/registrants/'.$webinar_slug);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function attendees(Request $request,string $webinar_slug)
    {
        try
        {
            $validator = Validator::make(['webinar_slug' => $webinar_slug], [
                'webinar_slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $errorString = implode(",",$validator->messages()->all());
                $error_data['status'] = false;
                $error_data['msg'] = $errorString;

                return redirect('webinar')->with('error', $errorString);
            }

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('webinar')->with('error','Medium record not found!');
            }

            $this->data['slug'] = $webinar_slug;
            $this->data['regs'] = Webinar_attendee::where('webinar_id',$webinar->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('admin.webinar.webinar_attendees')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function getAttendees(Request $request,string $webinar_slug)
    {
        try
        {

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('webinar')->with('success','Record not found!');
            }


            if($webinar->medium->slug == 'zoom')
            {
                $zoom = new Zoom();
                $response = $zoom->attendees($webinar);

                if(is_object($response))
                {
                    if(is_array($response->participants))
                    {
                        foreach ($response->participants as $item)
                        {
                            $is_exist = Webinar_attendee::where('email',$item->email)
                                ->where('webinar_id',$webinar->id)
                                ->first();

                            if(!is_object($is_exist))
                            {
                                //record does not exist, save
                                $user_exist = User::where('email',$item->email)->first();

                                $webinar_attendee = new Webinar_attendee();
                                $webinar_attendee->webinar_id = $webinar->id;
                                $webinar_attendee->user_id = is_object($user_exist) ? $user_exist->id : '';
                                $webinar_attendee->user_name = $item->user_name;
                                $webinar_attendee->email = $item->email;
                                $webinar_attendee->save();
                            }
//                        if()
                        }
                    }
                }
            } else {
                //get attendees for microsoft team
                $microsoft = new Microsoft();

                $response = $microsoft->getMeeting($webinar);

                dd($response);

                if(is_object($response))
                {
                    if(is_array($response->participants))
                    {
                        foreach ($response->participants->attendees as $item)
                        {
                            $is_exist = Webinar_attendee::where('email',$item->email)
                                ->where('webinar_id',$webinar->id)
                                ->first();

                            if(!is_object($is_exist))
                            {
                                //record does not exist, save
                                $user_exist = User::where('email',$item->email)->first();

                                $webinar_attendee = new Webinar_attendee();
                                $webinar_attendee->webinar_id = $webinar->id;
                                $webinar_attendee->user_id = is_object($user_exist) ? $user_exist->id : '';
                                $webinar_attendee->user_name = $item->user_name;
                                $webinar_attendee->email = $item->email;
                                $webinar_attendee->save();
                            }
//                        if()
                        }
                    }
                }
            }

            return redirect('webinar/attendees/'.$webinar_slug);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }


}
