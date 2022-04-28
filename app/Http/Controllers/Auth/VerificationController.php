<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\ResizeLogo;
use App\Jobs\SendEmail;
use App\Models\Certificate;
use App\Models\Company;
//use App\Models\CompanyStaff;
use App\Models\Emailcontent;
use App\Models\Otp;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Status;
use App\Models\Subscription;
use App\Providers\RouteServiceProvider;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

//use Intervention\Image\Image;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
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
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }


    public function verify(Request $request, $token)
    {

        try {
            $data['title'] = 'Setup Company';

            $otp = Otp::where('value', $token)->first();

            if (config('app.env') == 'production') {

                if (is_null($otp)) {
                    session(['error' => 'Email account does not exist']);
                    return redirect('home');
                }

                if (is_null($otp->user)) {
                    session(['error' => 'User record not found or expired']);
                    return redirect('home');
                }

                if ($otp->user->email_verified_at != null) {
                    session(['success' => 'Email verified already!, please login to continue']);
                    return redirect(route('login'));
                }

            }

            $data['company_staff'] = User::find($otp->user->id);
            $data['company'] = $company = $data['company_staff']->company;
            $data['company_id'] = $company->id;
            $certificate = Certificate::all()->toArray();

            $data['cert1_id'] = $certificate[0]['id'];
            $data['cert2_id'] = $certificate[1]['id'];
            $data['cert3_id'] = $certificate[2]['id'];

            $data['user'] = $user = $otp->user;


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

            $data['plan'] = json_encode($plan_array);


//            if(isset($_POST) && !empty($_POST))
//            {
//
//                dd($request->all());
//                $company->color = $request->input('company_color');
//                $company->design = $request->input('page_design');
//                $company->headline = $request->input('headline');
//                $company->body = $request->input('body');
//                $company->certificate = $request->input('certificate_type');
//                $company->employee_count = '';
//
//                if ($request->hasFile('logo')) {
//                    if ($request->file('logo')->isValid()) {
//                        $path = $request->file('logo')->store('');
//                        $company->logo = 'images/'.$path;
//
//                        $height = Image::make(public_path($company->logo))->height();
//                        $width = Image::make(public_path($company->logo))->width();
//
//                        if(($height == 250) && ($width == 40))
//                        {
//
//                        } else {
//                            $img = Image::make(asset($company->logo));
//                            // now you are able to resize the instance
//                            $img->resize(250, 40);
//                            // finally we save the image as a new file
//                            $img->save(public_path($company->logo));
//                        }
//                    }
//                }
//
//                $company->save();
//
//                if($company){
//
//                    //verify email
//                    $user = $otp->user;
//                    $user->email_verified_at = date('Y-m-d');
//                    $user->save();
//
//                    //add 14days free trial period to company
//                    $subscription = new Subscription();
//                    $startdate = date('Y-m-d');
//                    $enddate = date('Y-m-d', strtotime(CarbonImmutable::now()->add(14, 'day')));
//
//                    $subscription->company_id = $company->id;
//                    $subscription->plan_id = $request->input('plan_id');
//                    $subscription->staff_count = $request->input('staff_count');
//                    $subscription->frequency = $request->input('frequency');
//                    $subscription->cost = 0;
//                    $subscription->startdate = $startdate;
//                    $subscription->enddate = $enddate;
//                    $subscription->save();
//
//
//                    $url = 'http://' . $company->domain . '.' . config('app.domain') . '/login';
//
//                    session([
//                        'success'=>'Onboarding complete, you can setup your courses here...',
//                        'free_subscription'=>'yes',
//                        'url'=>$url,
//                        'user_id'=>$user->id,
//                        'user_email'=>$user->email,
//                        'company_id'=>$company->id,
//                        'subscription_id'=>$subscription->id,
//                        'plan_cost'=>$request->input('plan_cost'),
//                        'frequency'=>$request->input('frequency'),
//                        'staff_count'=>$request->input('staff_count'),
//                        'plan_id'=>$request->input('plan_id'),
//                        'currency'=>$request->input('currency')]);
//
//
//
//                    return redirect('payment/addcard');
//                }
//
//            }

            return view('auth.init_setup')->with($data);
        } catch (\Exception $e){
            throw new PageException($e);
        }
    }

    public function verifySave(Request $request)
    {

        try {

                $company = Company::find($request->input('company_id'));
                $company->color = $request->input('company_color');
                $company->design = $request->input('page_design');
                $company->headline = $request->input('headline');
                $company->body = $request->input('body');
                $company->certificate_id = $request->input('certificate_id');
                $company->employee_count = '';
                $company->random = time().uniqid();
                $company->logo = config('app.inlogo');

                if ($request->hasFile('logo')) {
                    if ($request->file('logo')->isValid()) {
                        $path = $request->file('logo')->store('');
                        $company->temp_logo = 'images/'.$path;
                    }
                }

                $company->save();

                //resize logo in the background
                ResizeLogo::dispatch($company);

//                if($company){

                    //verify email
                    $user = User::find($request->input('user_id'));
                    $user->email_verified_at = date('Y-m-d');
                    $user->save();

                    //add 14days free trial period to company
                    $subscription = new Subscription();
                    $startdate = date('Y-m-d');
                    $enddate = date('Y-m-d', strtotime(CarbonImmutable::now()->add(14, 'day')));

                    $subscription->company_id = $company->id;
                    $subscription->plan_id = $request->input('plan_id');
                    $subscription->staff_count = $request->input('staff_count');
                    $subscription->frequency = $request->input('frequency');
                    $subscription->cost = 0;
                    $subscription->startdate = $startdate;
                    $subscription->enddate = $enddate;
                    $subscription->save();


                    //send mail to admin
                    $msg = Emailcontent::getContent('new-subscription-admin');
                    $msg = str_replace('{{company}}', $company->name ?? '', $msg);
                    $msg = str_replace('{{staff_count}}', $subscription->staff_count, $msg);
                    $msg = str_replace('{{frequency}}', $subscription->frequency, $msg);
                    $msg = str_replace('{{cost}}', money_price($request->input('plan_cost')), $msg);
                    $msg = str_replace('{{startdate}}', $subscription->startdate, $msg);
                    $msg = str_replace('{{enddate}}', $subscription->enddate, $msg);


                    $mail = new Mail;
                    $mail->subject = 'Free Subscription';
                    $mail->to = Setting::getValue('admin_email');
                    $mail->content =  $msg;
                    $mail->company_id = $company->id;
                    $mail->save();
                    SendEmail::dispatch($mail);

                    if (config('app.env') == 'production') {
                        $url = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                    } else {
                        $url = 'http://' . $company->domain . '.' . config('app.domain') . '/login';
                    }
//                    session([
//                        'success'=>'Onboarding complete, you can setup your courses here...',
//                        'free_subscription'=>'yes',
//                        'url'=>$url,
//                        'user_id'=>$user->id,
//                        'user_email'=>$user->email,
//                        'company_id'=>$company->id,
//                        'subscription_id'=>$subscription->id,
//                        'plan_cost'=>$request->input('plan_cost'),
//                        'frequency'=>$request->input('frequency'),
//                        'staff_count'=>$request->input('staff_count'),
//                        'plan_id'=>$request->input('plan_id'),
//                        'currency'=>$request->input('currency')]);



                    return redirect($url);
//                }


        } catch (\Exception $e){
            throw new PageException($e);
        }
    }
}
