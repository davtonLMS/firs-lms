<?php

namespace App\Http\Controllers\Hr;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\CreateWebinarZoom;
use App\Jobs\SendEmail;
use App\Models\Category;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Webinar;
use App\Models\Webinar_attendee;
use App\Models\Webinar_hr;
use App\Models\Webinar_register;
use App\ThirdParty\Microsoft;
use App\ThirdParty\Zoom;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HrWebinarController extends Controller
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
            $this->data['company'] = $company = $request->tenant;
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

            if((count($_GET) > 0) && !isset($_GET['code'])) {
                $fromDate = $_GET['sd'];
                $toDate = $_GET['ed'];

                $this->data['webinar'] = Webinar::where('company_id',$company->id)
                    ->orderBy('id','desc')
                    ->whereBetween('created_at',[$fromDate, $toDate])
                    ->paginate($this->page_count);
            } else {
                $this->data['webinar'] = Webinar::where('company_id',$company->id)
                    ->orderBy('id','desc')
                    ->paginate($this->page_count);
            }


            $staff_role_id = Role::getId('staff');
            $this->data['staffs'] = User::where('company_id',$company->id)
                ->where('role_id',$staff_role_id)->get();

            $this->data['webinarpage'] = 'yes';

            return view('hr.webinar.hr_webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function add(Request $request)
    {
        try
        {
            $this->data['company'] = $company = $request->tenant;
            $slug = Str::slug($request->input('name'));
            $medium = $request->input('medium');

            $category = Category::where('slug',$medium)->first();

            $category_id = is_object($category) ? $category->id : null;

            $url = 'https://' . $company->domain . '.' . config('app.domain') . '/login';

            $is_exist = Webinar::where('slug',$slug)->first();

            $date = date('Y-m-d', strtotime($request->input('date')));
            $start_time = date('g:i a', strtotime($request->input('start_time')));
            $end_time = date('g:i a', strtotime($request->input('end_time')));
            $period = $start_time.' - '.$end_time;

            if(!is_object($is_exist)){

                $webinar = new Webinar();
                $webinar->name = $request->input('name');
                $webinar->slug = $slug;
                $webinar->user_id = Auth::id();
                $webinar->company_id = $company->id;
                $webinar->category_id = $category_id;
                $webinar->link = $request->input('link');
                $webinar->tags = $request->input('tag');
                $webinar->date = $date;
                $webinar->start_time = $start_time;
                $webinar->end_time = $end_time;
                $webinar->participants = $request->input('participants');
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

                $email_notification = Email_notification::getId('assign-webinar');
                $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


                if($webinar)
                {
                    //map staffs to webinar
                    if($request->input('send_to_all') == 'yes')
                    {
                        //get all staffs
//                        $all_hrs = User::where('role_id',Role::getId('hr'))
//                            ->whereNotNull('company_id')
//                            ->get();
                        $staff_role_id = Role::getId('staff');
                        $staffs = User::where('company_id',$company->id)
                            ->where('role_id',$staff_role_id)
                            ->get();
                    } else {
                        $staffs = User::whereIn('id', $request->input('staffs'))
                            ->where('company_id',$company->id)
                            ->get();
                    }

                    $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';

                    foreach ($staffs as $staff)
                    {
                        $webinar_hr = new Webinar_hr();
                        $webinar_hr->webinar_id = $webinar->id;
                        $webinar_hr->company_id = $staff->company_id;
                        $webinar_hr->user_id = $staff->id;
                        $webinar_hr->save();

                        $msg = Emailcontent::getContent('webinar-to-staff');
                        $msg = str_replace('{{username}}', $staff->firstname.' '.$staff->lastname, $msg);
                        $msg = str_replace('{{name}}', $webinar->name, $msg);
                        $msg = str_replace('{{date}}', $webinar->date, $msg);
                        $msg = str_replace('{{time}}', $period, $msg);
                        $msg = str_replace('{{link}}', $url, $msg);
                        $msg = str_replace('{{login}}', $loginUrl, $msg);


                        $mail = new Mail;
                        $mail->subject = 'New Webinar';
                        $mail->to = $staff->email;
                        $mail->user_id = $staff->id;
                        $mail->email_notification_id = $email_notification_id;
                        $mail->content = $msg;
                        $mail->save();

                        SendEmail::dispatch($mail);
                    }

                    return redirect('hr/webinar')->with('success','Webinar created successfully!');
                }

            } else {
                return redirect('hr/webinar')->with('success','Webinar Exists!');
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
                return redirect('hr/webinar')->with('success','Webinar saved!');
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

    public function invitees(Request $request,$domain, string $webinar_slug)
    {
        try
        {
            $validator = Validator::make(['webinar_slug' => $webinar_slug], [
                'webinar_slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $error_msg = implode(",",$validator->messages()->all());
                return redirect('hr/webinar')->with('error', $error_msg);
            }
            $this->data['company'] = $request->tenant;

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('hr/webinar')->with('error','Medium record not found!');
            }

            $this->data['slug'] = $webinar_slug;
            $this->data['regs'] = Webinar_hr::where('webinar_id',$webinar->id)
                ->with('user')
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('hr.webinar.hr_webinar_invitees')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function registrants(Request $request, $domain, string $webinar_slug)
    {
        try
        {
            $validator = Validator::make(['slug' => $webinar_slug], [
                'slug' => 'required|string|exists:webinar,slug'
            ]);

            if ($validator->fails()) {
                $errorString = implode(",",$validator->messages()->all());
                $error_data['status'] = false;
                $error_data['msg'] = $errorString;

                return redirect('hr/webinar')->with('error', $errorString);
            }

            $this->data['company'] = $request->tenant;

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('hr/webinar')->with('error','Medium record not found!');
            }

            $this->data['slug'] = $webinar_slug;
            $this->data['regs'] = Webinar_register::where('webinar_id',$webinar->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('hr.webinar.hr_webinar_registrants')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function getRegistrants(Request $request,string $webinar_slug)
    {
        try
        {

            dd($webinar_slug);
            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('hr/webinar')->with('success','Record not found!');
            }




            return redirect('webinar/registrants/'.$webinar_slug);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function attendees(Request $request,$domain, string $webinar_slug)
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

                return redirect('hr/webinar')->with('error', $errorString);
            }

            $this->data['company'] = $request->tenant;

            $webinar = Webinar::where('slug',$webinar_slug)->with('medium')->first();

            if(!is_object($webinar))
            {
                return redirect('hr/webinar')->with('error','Medium record not found!');
            }

            $this->data['slug'] = $webinar_slug;
            $this->data['regs'] = Webinar_attendee::where('webinar_id',$webinar->id)
                ->orderBy('id','desc')
                ->paginate($this->page_count);

            return view('hr.webinar.hr_webinar_attendees')->with($this->data);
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
