<?php

namespace App\Http\Controllers\Hr;

use Adldap\Laravel\AdldapAuthServiceProvider;
use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Access;
use App\Models\Access_user;
use App\Models\ActiveDirectorySetting;
use App\Models\Card;
use App\Models\Certificate;
use App\Models\Country;
use App\Models\Coursedev;
use App\Models\Email_notification;
use App\Models\Email_notification_user;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Route;
use App\Models\Setting;
use App\Models\State;
use App\Models\Subscription;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Adldap\Laravel\Facades\Adldap;
use App\Models\Category;
use App\Models\CourseAssignHistory;
use App\Models\OpenLibrary;

//use Illuminate\Validation\Validator;

class HrSettingController extends Controller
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
    public function billing(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['subscription'] = $request->subscription;

            $this->data['pagename'] = 'billing';

            if (is_object($this->data['subscription'])) {
                $this->data['subscription_plan'] = $this->data['subscription']->plan;
                $this->data['enddate'] = $this->data['subscription']->enddate;
            } else {
                $this->data['subscription_plan'] = null;
                $this->data['enddate'] = null;
            }

            $plan = Plan::all();
            $plan_array = [];

            foreach ($plan as $item) {
                if ($item->annual_cost == 0) {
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

            $this->data['billing_page'] = 'yes';

            return view('hr.setting.billing')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function getPlanBilling(Request $request)
    {
        try {
            $company = $request->tenant;

            //check if user has an active subscription
            //            $today = date('Y-m-d');
            //            $subscription = Subscription::where(DB::raw("DATEDIFF(enddate,'".$today."')"),'>','0')
            //                ->where('company_id',$company->id)
            //                ->first();

            //            if(is_object($subscription))
            //            {
            //                return back()->with('error','you have an active subscription in place');
            //            }

            session([
                'success' => 'Add or select a card to charge',
                'plan_cost' => $request->input('plan_cost'),
                'frequency' => $request->input('frequency'),
                'staff_count' => $request->input('staff_count'),
                'plan_id' => $request->input('plan_id'),
                'currency' => $request->input('currency')
            ]);

            return redirect('hr/billing/cards');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function cards(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['cards'] = $cards = Card::where('company_id', $company->id)->get();

            return view('hr.setting.cards')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function emailnotification(Request $request)
    {
        $this->data['title'] = 'Email Notifications';

        $this->data['company'] = $company = $request->tenant;
        $this->data['pagename'] = 'setting';

        $this->data['emails'] = Email_notification::all();
        $em_toArray = Email_notification::get()->pluck('id')->toArray();
        $this->data['user_emails'] = Email_notification_user::where('user_id', Auth::id())->get()->pluck('email_notification_id')->toArray();

        if (isset($_POST) && !empty($_POST)) {

            //delete the existing records 
            Email_notification_user::where('user_id', Auth::id())->delete();

            $email_notification_ids = $request->input('email_notification_ids') ?? [];

            //get array difference
            $array_diff = array_diff($em_toArray, $email_notification_ids);

            foreach ($array_diff as $id) {
                //save to db
                $email_notification_user = new Email_notification_user();
                $email_notification_user->user_id = Auth::id();
                $email_notification_user->email_notification_id = $id;
                $email_notification_user->save();
            }

            return redirect('hr/emailnotification')->with('success', 'email settings saved');
        }

        return view('hr.dashboard.hr_email_notification')->with($this->data);
    }

    public function courseCards(Request $request, $course_id)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['course_id'] = $course_id;

            $this->data['cards'] = $cards = Card::where('company_id', $company->id)->get();

            return view('hr.setting.course_cards')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function setting(Request $request)
    {

        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['url'] = 'hr/mail/loginreminder/' . $company->id;

            return view('hr.setting.setting')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function admins(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $this->data['user'] = Auth::user();

            $this->data['pagename'] = 'admins';

            $admins = User::with('accessPaths')->where('company_id', $company->id)
                ->where('sub_admin', 1)
                ->where('id', '!=', Auth::id());

            if (isset($_GET['s'])) {
                $searchTerm = $_GET['s'];
                $admins->whereRaw("MATCH (`firstname`,`lastname`,`email`,`staffid`) AGAINST ('" . $searchTerm . "')");
            }

            $this->data['admins'] = $admins->paginate(10);
            $this->data['access'] = Route::where('name', '!=', '')
                ->where('name', '!=', 'hr.Dashboard')
                ->get()
                ->map(function ($route) {
                    $label = strtoupper($route->method ?? 'GET') . ' — ' . $route->uri . ' (' . str_replace('tenant.hr.', '', $route->name) . ')';
                    $route->display_label = $label;
                    return $route;
                });

            return view('hr.setting.hr_admins')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function adminsAdd(Request $request)
    {
        try {
            $this->data['pagename'] = 'admins';
            $this->data['company'] = $company = $request->tenant;

            $staff_role_id = Role::getId('staff');
            $staffs = User::where('company_id', $company->id)
                ->where('role_id', $staff_role_id)
                ->select('firstname', 'lastname', 'email', 'id')
                ->orderBy('id', 'desc');

            $this->data['staffs'] = $staffs;
            // $this->data['access'] = Route::where('name','!=', '')->where('name','!=','hr.Dashboard')->get();
            $this->data['access'] = Route::where('name', '!=', '')
                ->where('name', '!=', 'hr.Dashboard')
                ->get()
                ->map(function ($route) {
                    $label = strtoupper($route->method ?? 'GET') . ' — ' . $route->uri . ' (' . str_replace('tenant.hr.', '', $route->name) . ')';
                    $route->display_label = $label;
                    return $route;
                });


            // dd($this->data['access']);
            return view('hr.setting.hr_admins_add')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function adminsSave(Request $request)
    {
        try {
            $company = $request->tenant;
            $password = "dvs" . time();




            $email = $request->input('email');
            $is_user_exist = User::where('email', $email)->where('company_id', $company->id)->first();

            if ($company->domain == "accionmfb" && !str_contains($email, '@accionmfb.com')) {
                return back()->with('error', "Email must be an Accion MFB email address");
            }


            if (is_object($is_user_exist)) {
                $user = $is_user_exist;
                // User::where('email', $email)->update(['sub_admin' => 1]);
                $user->update(['sub_admin' => 1]);
            } else {
                //add hr
                $user = new User();
                $user->company_id = $company->id;
                $user->role_id = Role::getId('staff');
                $user->phone = time();
                $user->firstname = $request->input('firstname');
                $user->email = $email;
                $user->sub_admin = 1;
                $user->password = Hash::make($password);
                $user->email_verified_at = date('Y-m-d');
                $user->save();

                //send email
                $mail = new Mail;
                $mail->subject = 'Welcome to ' . getConfig('app.name');
                $mail->to = $user->email;
                $mail->company_id = $company->id;

                $url = 'https://' . $company->domain . '.' . config('app.domain') . '/login';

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

            $access_ids = $request->input('access_id', []);
            if (empty($access_ids)) {
                return back()->with('error', 'Access ID is required');
            }


            // $access_user = new Access_user();
            // $access_user->user_id = $user->id;
            // $access_user->route_name = 'tenant.hr.Dashboard';
            // $access_user->company_id = $company->id;
            // $access_user->save();

            foreach ($access_ids as $aci) {
                $routeModel = Route::where('id', $aci)->first();
                $access_user = new Access_user();
                $access_user->access_id = $aci;
                // $access_user->route_name = $routeModel->name;
                // $access_user->controller = $routeModel->controller;
                // $access_user->uri = $routeModel->uri;
                // $access_user->company_id = $company->id;
                $access_user->user_id = $user->id;
                $access_user->save();
            }


            return redirect('hr/admins')->with('success', 'Admin added successfully');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function adminsEdit(Request $request)
    {
        // dd($request->all());

        try {
            $company = $request->tenant;

            $user = User::where('id', $request->user_id)
                ->where('company_id', $company->id)
                ->firstOrFail();

            // Validate company-specific email
            if ($company->domain == "accionmfb" && !str_contains($user->email, '@accionmfb.com')) {
                return back()->with('error', "Email must be an Accion MFB email address");
            }

            $access_ids = $request->input('access_id', []);
            if (empty($access_ids)) {
                return back()->with('error', 'Access ID is required');
            }

            // Fetch all route models at once
            $routes = Route::whereIn('id', $access_ids)->get()->keyBy('id');

            // First delete old access not in new list
            Access_user::where('user_id', $user->id)
                ->whereNotIn('access_id', $access_ids)
                ->delete();

            // Add/update new access
            foreach ($access_ids as $aci) {
                $routeModel = $routes[$aci];

                $access_user = new Access_user();
                $access_user->access_id = $aci;
                // $access_user->route_name = $routeModel->name;
                // $access_user->controller = $routeModel->controller;
                // $access_user->uri = $routeModel->uri;
                // $access_user->company_id = $company->id;
                $access_user->user_id = $user->id;
                $access_user->save();
            }

            return redirect('hr/admins')->with('success', 'Admin updated successfully');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function adminProfile(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['user'] = Auth::user();

            $this->data['country'] = Country::all();
            $this->data['state'] = State::all();

            return view('hr.setting.hr_admin_profile')->with($this->data);
        } catch (\Exception $e) {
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

            return back()->with('success', 'Profile edited!');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function companyProfileView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['state'] = State::all();
            $this->data['country'] = Country::all();

            return view('hr.setting.company_profile')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function adSetting(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['setting'] = $setting = ActiveDirectorySetting::where('company_id', $company->id)->first();

            if (isset($_POST) && !empty($_POST)) {

                //update settings
                $setting->host = $request->input('host');
                $setting->port = $request->input('port');
                $setting->basedn = $request->input('basedn');
                $setting->username = $request->input('username');
                $setting->password = $request->input('password');
                $setting->save();

                if ($setting) {
                    return redirect('hr/setting')->with('success', 'LDAP settings updated!');
                }
            }

            return view('hr.setting.ldap_setting')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function openLibrary(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['setting'] = $setting = ActiveDirectorySetting::where('company_id', $company->id)->first();
            $this->data['history'] = CourseAssignHistory::where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);
            $this->data['library'] = OpenLibrary::where('company_id', $company->id)
                ->orderBy('id', 'desc')
                ->paginate($this->page_count);
            $this->data['category'] = Category::where('company_id', $company->id)
                ->orderBy('id', 'desc')->get();

            return view('hr.setting.openlibrary')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function uploadOpenLibrary(Request $request)
    {
        try {
            // dd($request->all());
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'description' => 'required',
                'tag' => 'required',
                'author' => 'required',
                'header' => 'required|file|mimes:png,jpg,jpeg',
                'resource' => 'required|file|mimes:docx,pdf',
            ]);
            if ($validator->fails()) {
                $errorString = implode(" | ", $validator->messages()->all());
                session(['error' => $errorString]);
                return back();
            }

            $this->data['company'] = $company = $request->tenant;


            $openlibrary = new OpenLibrary();
            $openlibrary->company_id = $company->id;
            $openlibrary->category_id = $request->input('tag');
            $openlibrary->title = $request->input('title');
            $openlibrary->description = $request->input('description');
            $openlibrary->author = $request->input('author');


            if ($request->hasFile('header')) {
                // For live
                if ($request->file('header')->isValid()) {
                    $path = $request->file('header')->store('');
                    $openlibrary->header_path = 'images/' . $path;
                }
                // for local
                // if ($request->file('header')->isValid()) {
                //     $file = $request->file('header');
                //     $fileName = time() . '_' . $file->getClientOriginalName();
                //     $file->move(public_path('images'), $fileName);

                //     $openlibrary->header_path = 'images/' . $fileName;
                // }
            }

            if ($request->hasFile('resource')) {
                // for live
                if ($request->file('resource')->isValid()) {
                    $path = $request->file('resource')->store('');
                    $openlibrary->resource_path = 'images/' . $path;
                }

                // for local
                // if ($request->file('resource')->isValid()) {
                //     $file = $request->file('resource');
                //     $fileName = time() . '_' . $file->getClientOriginalName();
                //     $file->move(public_path('images'), $fileName);

                //     $openlibrary->resource_path = 'images/' . $fileName;
                // }
            }

            $openlibrary->save();

            return back()->with('success', "Resource uploaded successfully");
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
    public function editOpenLibrary(Request $request)
    {
        try {
            // dd($request->all());

            $this->data['company'] = $company = $request->tenant;


            $openlibrary = OpenLibrary::where('company_id', $company->id)->where('id', $request->input('library_id'))->first();
            if (!is_object($openlibrary)) {
                return back()->with('error', 'Open Library record not found!');
            }

            $openlibrary->company_id = $company->id;
            $openlibrary->category_id = $request->input('tag');
            $openlibrary->title = $request->input('title');
            $openlibrary->description = $request->input('description');
            $openlibrary->author = $request->input('author');


            if ($request->hasFile('header')) {
                // For live
                if ($request->file('header')->isValid()) {

                    if ($openlibrary->header_path && file_exists(public_path($openlibrary->header_path))) {
                        unlink(public_path($openlibrary->header_path));
                    }
                    $path = $request->file('header')->store('');
                    $openlibrary->header_path = 'images/' . $path;
                }
                // for local
                // if ($request->file('header')->isValid()) {


                //     if ($openlibrary->header_path && file_exists(public_path($openlibrary->header_path))) {
                //         unlink(public_path($openlibrary->header_path));
                //     }
                //     $file = $request->file('header');
                //     $fileName = time() . '_' . $file->getClientOriginalName();
                //     $file->move(public_path('images'), $fileName);

                //     $openlibrary->header_path = 'images/' . $fileName;
                // }
            }

            if ($request->hasFile('resource')) {
                // for live
                if ($request->file('resource')->isValid()) {
                    if ($openlibrary->resource_path && file_exists(public_path($openlibrary->resource_path))) {
                        unlink(public_path($openlibrary->resource_path));
                    }
                    $path = $request->file('resource')->store('');
                    $openlibrary->resource_path = 'images/' . $path;
                }

                // for local
                // if ($request->file('resource')->isValid()) {
                //     if ($openlibrary->resource_path && file_exists(public_path($openlibrary->resource_path))) {
                //         unlink(public_path($openlibrary->resource_path));
                //     }
                //     $file = $request->file('resource');
                //     $fileName = time() . '_' . $file->getClientOriginalName();
                //     $file->move(public_path('images'), $fileName);
                //     $openlibrary->resource_path = 'images/' . $fileName;
                // }
            }

            $openlibrary->save();

            return back()->with('success', "Resource Edited successfully");
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function DeleteOpenLibrary(Request $request, string $library_id)
    {
        try {

            $this->data['company'] = $request->tenant;

            $OpenLibrary = OpenLibrary::where('id', $library_id)->first();

            if (!is_object($OpenLibrary)) {
                return back()->with('error', 'Open Library record not found!');
            }

            if ($OpenLibrary->header_path && file_exists(public_path($OpenLibrary->header_path))) {
                unlink(public_path($OpenLibrary->header_path));
            }
            if ($OpenLibrary->resource_path && file_exists(public_path($OpenLibrary->resource_path))) {
                unlink(public_path($OpenLibrary->resource_path));
            }
            OpenLibrary::where("id", $library_id)->delete();

            return redirect('hr/company/open-library')->with('success', 'Open Library deleted successfully');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function companyProfileSave(Request $request)
    {
        try {

            $company = $request->tenant;

            $company->country_id = $request->input('country_id');
            $company->state_id = $request->input('state_id');
            $company->phone = $request->input('phone');
            $company->address = $request->input('address');
            $company->save();


            return redirect('hr/setting')->with('success', 'profile updated');
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function changePasswordView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;
            $user = Auth::user();
            if (is_object($user->role)) {
                if ($user->role->slug == 'staff') {
                    $this->data['layout_path'] = 'layouts.Staff';
                } else {
                    $this->data['layout_path'] = 'layouts.Hr';
                }
            }

            return view('hr.setting.change_password')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function changePasswordSave(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required|string',
                'password' => ['required', 'string', 'min:6'],
                'password_confirmation' => ['required', 'string', 'min:6'],
            ]);

            if ($validator->fails()) {
                $errorString = implode(",", $validator->messages()->all());
                return back()->with('error', $errorString);
            }

            $user = Auth::user();

            $company = $request->tenant;

            if ($company->domain == "accionmfb") {
                return back()->with('error', 'You are not allowed to change password on this platform, kindly change on Zoho');
            }

            $current_password = $request->input('current_password');
            $password = $request->input('password');
            $password_confirmation = $request->input('password_confirmation');


            if (Hash::check($current_password, $user->password)) {
                if ($password == $password_confirmation) {
                    $user->password = Hash::make($password);
                    $user->password_update = 1;
                    $user->save();

                    session(['success' => 'Password changed successfully!']);
                } else {
                    session(['error' => 'Password does not match!']);
                }
            } else {
                session(['error' => 'Invalid current password!']);
            }

            if ($user->role->slug == 'staff') {
                $redirectUrl = "sf/changepassword";
            } else {
                $redirectUrl = "hr/changepassword";
            }

            return redirect($redirectUrl);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function customizeDashboardView(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['dashboard_view'] = 'yes';

            $plan = Plan::all();
            $plan_array = [];

            foreach ($plan as $item) {
                if ($item->annual_cost == 0) {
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

            // dd($company->physicalcertificate->name );
            return view('hr.setting.customize_dashboard')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function customizeDashboardSave(Request $request)
    {
        try {

            //get certificate
            $certificate = Certificate::where('slug', $request->input('certificate_type'))->first();
            $certificate_p = Certificate::where('slug', $request->input('certificate_type_p'))->first();

            $company = $request->tenant;

            $company->headline = $request->input('welcome_headline');
            $company->body = $request->input('welcome_text');
            $company->color = $request->input('company_color');
            $company->design = $request->input('page_design');
            if (is_object($certificate)) {
                $company->certificate_id = $certificate->id;
            }
            if (is_object($certificate_p)) {
                $company->physical_calender_id = $certificate_p->id;
            }


            if ($request->hasFile('logo')) {
                if ($request->file('logo')->isValid()) {
                    $path = $request->file('logo')->store('');
                    $company->logo = 'images/' . $path;
                }
            }

            $company->save();

            if ($company) {
                $msg = 'Update saved';
            } else {
                $msg = 'No changes were saved...';
            }

            return redirect('hr/setting')->with('success', $msg);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function development(Request $request)
    {
        try {
            $this->data['company'] = $company = $request->tenant;

            $this->data['requests'] = Coursedev::orderBy('id', 'desc')
                ->where('company_id', $company->id)
                ->paginate($this->page_count);

            $this->data['pagename'] = 'development';

            return view('hr.setting.hr_development')->with($this->data);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }

    public function developmentSave(Request $request)
    {
        try {
            $company = $request->tenant;
            $user = Auth::user();

            $coursedev = new Coursedev();
            $coursedev->company_id = $company->id;
            $coursedev->user_id = $user->id;
            $coursedev->type = $request->input('type');
            $coursedev->description = $request->input('description');
            $coursedev->save();

            if ($coursedev) {
                //send message to davton admin
                $admin = Setting::getValue('admin_email');

                //send email
                $mail = new Mail;
                $mail->subject = 'Course Development Request';
                $mail->to = $admin;
                $mail->company_id = $company->id;

                $message = "Hello Admin,<br>";
                $message .= "A company has just requested for course development, see details below...<br><br>";
                $message .= "Company: " . $company->name . " <br>";
                $message .= "Contact Name: " . $user->firstname . ' ' . $user->lastname . " <br>";
                $message .= "Contact Email: " . $user->email . " <br>";
                $message .= "Contact Phone: " . $user->phone . " <br>";
                $message .= "Request Type: " . ucfirst($request->input('type')) . " <br>";
                $message .= "Description: " . $request->input('description') . " <br>";


                $mail->content = $message;
                $mail->save();

                SendEmail::dispatch($mail);

                return back()->with('success', 'Request sent successfully and DavtonLMS Admin notified');
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
