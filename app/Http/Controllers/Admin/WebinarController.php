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
use App\Models\CompanyStaff;
use App\Models\Content;
use App\Models\Course;
use App\Models\Department;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\Status;
use App\Models\Topic;
use App\Models\Webinar;
use App\ThirdParty\Microsoft;
use App\ThirdParty\Zoom;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

    public function graphcallback(Request $request)
    {
        // Validate state
        $expectedState = session('oauthState');
        $request->session()->forget('oauthState');
        $providedState = $request->query('state');

        if (!isset($expectedState)) {
            // If there is no expected state in the session,
            // do nothing and redirect to the home page.
            return redirect('/');
        }

        if (!isset($providedState) || $expectedState != $providedState) {
            return redirect('/')
                ->with('error', 'Invalid auth state')
                ->with('errorDetail', 'The provided auth state did not match the expected value');
        }

        // Authorization code should be in the "code" query param
        $authCode = $request->query('code');
        if (isset($authCode)) {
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

            try {
                // Make the token request
                $accessToken = $oauthClient->getAccessToken('authorization_code', [
                    'code' => $authCode
                ]);

                // TEMPORARY FOR TESTING!
                return redirect('/')
                    ->with('error', 'Access token received')
                    ->with('access_token', $accessToken->getToken() )
                    ->with('errorDetail', $accessToken->getToken());
            }
            catch (League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
                return redirect('/')
                    ->with('error', 'Error requesting access token')
                    ->with('errorDetail', $e->getMessage());
            }

        }

        return redirect('/')
            ->with('error', $request->query('error_description'))
            ->with('errorDetail', $request->query('error_description'));
    }



    public function index(Request $request)
    {
        try
        {

//            dd($_SESSION);
//            $zoom = new Zoom();
//lowkeysert
//            $response = $zoom->createWebinar();

//            $url = 'https://login.microsoftonline.com/7aecadf6-b711-4870-8eb9-bbcfb14876d0/oauth2/v2.0/authorize?response_type=code&response_mode=query&state=12345&redirect_uri=http%3A%2F%2Fadmin.davton.local%2Fgetconsent&scope=offline_access%20user.read%20mail.read&client_id=e113d883-6e9d-4be2-b3fa-16f427494d52';
            $team = new Microsoft();
            //get token
            $url = $team->authorizeToken();

            header('Location: ' . $url);
            exit();


//            $oauthClient = new \League\OAuth2\Client\Provider\GenericProvider([
//                'clientId'                => env('OAUTH_APP_ID'),
//                'clientSecret'            => env('OAUTH_APP_PASSWORD'),
//                'redirectUri'             => env('OAUTH_REDIRECT_URI'),
//                'urlAuthorize'            => env('OAUTH_AUTHORITY').env('OAUTH_AUTHORIZE_ENDPOINT'),
//                'urlAccessToken'          => env('OAUTH_AUTHORITY').env('OAUTH_TOKEN_ENDPOINT'),
//                'urlResourceOwnerDetails' => '',
//                'scopes'                  => env('OAUTH_SCOPES')
//            ]);


//            $provider = new \League\OAuth2\Client\Provider\GenericProvider([
//                'clientId'                => config('teams.OAUTH_APP_ID'),    // The client ID assigned to you by the provider
//                'clientSecret'            => config('teams.OAUTH_APP_PASSWORD'),   // The client password assigned to you by the provider
//                'redirectUri'             => config('teams.OAUTH_REDIRECT_URI'),
//                'urlAuthorize'            => config('teams.OAUTH_AUTHORITY').config('teams.OAUTH_AUTHORIZE_ENDPOINT'),
//                'urlAccessToken'          => config('teams.OAUTH_AUTHORITY').config('teams.OAUTH_TOKEN_ENDPOINT'),
//                'urlResourceOwnerDetails' => ''
//            ]);
//
//
////            try {
//
//                // Try to get an access token using the resource owner password credentials grant.
//                $accessToken = $provider->getAccessToken('password', [
//                    'username' => 'tobiobasa@yahoo.com',
//                    'password' => 'D@vton8020'
//                ]);
//
//
//                dd($accessToken);

//            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
//
//                // Failed to get the access token
//                exit($e->getMessage());
//
//            }

//
            $team = new Microsoft();
            //get token
            $response = $team->createAMeeting();
//
            dd($response);

            $this->data['title'] = 'Manage Webinar';

            $this->data['webinar'] = Webinar::orderBy('id','desc')->paginate($this->page_count);

            $this->data['webinarpage'] = 'yes';

            return view('admin.webinar.webinar')->with($this->data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function getconsent()
    {
        if(isset($_GET['code'])){
            echo $_GET['code'];
        } else {
            echo 'get consent';
        }

        exit;
    }


    public function add(Request $request)
    {
        try
        {

            $slug = Str::slug($request->input('name'));
            $date = $request->input('date');
            $time = $request->input('time');
            $medium = $request->input('medium');

            $category = Category::where('slug',$medium)->first();

            $category_id = is_object($category) ? $category->id : null;

            $is_exist = Webinar::where('slug',$slug)->where('date',$date)->first();

            if(!is_object($is_exist)){
                $webinar = new Webinar();
                $webinar->name = $request->input('name');
                $webinar->slug = $slug;
                $webinar->user_id = Auth::id();
                $webinar->category_id = $category_id;
                $webinar->link = $request->input('link');
                $webinar->date = $date->input('date');
                $webinar->time = $time->input('link');
                $webinar->participants = $request->input('participants');
                $webinar->cost = $request->input('cost');

                if ($request->hasFile('image')) {
                    if ($request->file('image')->isValid()) {
                        $path = $request->file('image')->store('');
                        $webinar->image = 'images/'.$path;
                    }
                }

                $webinar->save();

                if(is_object($category)){
                    switch ($medium){
                        case 'zoom':
                            CreateWebinarZoom::dispatch($webinar);
                            break;

                        case 'microsoft-team':
                            CreateWebinarMicrosoft::dispatch($webinar);
                            break;
                    }
                }

                if($webinar){
                    session(['success'=>'Webinar Created']);
                    return redirect('webinar');
                }

            } else {
                session(['success'=>'Webinar Exists!']);
                return redirect('webinar');
            }



        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
