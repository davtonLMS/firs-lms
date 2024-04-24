<?php


namespace App\Http\Controllers;

use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Course_company;
use App\Models\Mail;
use App\Models\Subscription;
use App\ThirdParty\Paystack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


use Carbon\Carbon;
use Carbon\CarbonImmutable;


use App\User;
use App\Models\Status;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\Webhook;
use App\Models\Card;
use App\Models\Emailcontent;
use Illuminate\Support\Str;


class PayController
{
       public function __construct()
        {
        }

        public function addCard(Request $request)
        {
            $company = Company::find(session()->pull('company_id'));
            //add user card

            $user_id = session()->pull('user_id');
            $email = session()->pull('user_email');

            $staff_count =  session()->pull('staff_count');
            $frequency =    session()->pull('frequency');
            $plan_id =    session()->pull('plan_id');

            $reference_name = 'addfreecard_';
            $amount = 50;
            $description = 'Add Card for Free Subscription';
            $callback_url = url('payment/callback');
            $slug = 'free';


            do {
                $reference = $reference_name.$user_id.time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while(!is_null($is_exist));

            //get plan details


            //SAVE INTO TRANSACTION
            $transaction = new Transaction;
            $transaction->company_id =  $company->id;
            $transaction->user_id =  $user_id;
            $transaction->plan_id =  $plan_id;
            $transaction->staff_count =  $staff_count ?? '';
            $transaction->frequency =  $frequency ?? '';
            $transaction->reference =  $reference;
            $transaction->amount =  $amount;
            $transaction->status_id =  Status::getId('initiated');
            $transaction->description  = $description;
            $transaction->subscription_id  = session()->pull('subscription_id');
            $transaction->slug  = $slug;
            $transaction->save();


            $payload['email'] = $email;
            $payload['amount'] = $amount * 100;
            $payload['reference'] = $reference;
            $payload['callback_url'] = $callback_url;


            //initialize transaction by calling paystack helper
            $paystack = new Paystack();
            $tranx = $paystack->init((object) $payload);

            if(isset($tranx->api_status)){
                session(['error'=>$tranx->msg]);
                return back();
            }

            header('Location: ' . $tranx->data->authorization_url);
            exit();
        }

        public function callBack()
        {

            $data['title'] = 'Transaction Status';

            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';

            $transaction = $data['transaction'] = Transaction::where('reference',$reference)->first();

            $user = $transaction->user;
            $company = $transaction->company;

            if($transaction->callback == 1){
                session(['success'=>'Transaction Updated']);
                $data['payment_status'] = true;
                $data['status'] = 'Transaction Status';
                $data['msg']  = 'Your payment for the subscription was processed. Please click on transactions to see updates';
            } else {

                if(!$reference){
                    die('No reference supplied');
                }

                $paystack = new Paystack();
                $tranx = $paystack->verify($reference);

                if(isset($tranx->api_status)){
                    session(['error'=> $tranx->msg]);
                    return back();
                }

                $auth = $tranx->data->authorization;

                //save thirdparty and comprehensive payment into
                if('success' == $tranx->data->status){
                    //check if card exist
                    $card_exist = Card::where('number',$auth->last4)
                        ->where('email', $user->email)
                        ->where('bank',$auth->bank)
                        ->first();

                    if(!is_object($card_exist)){
                        //save card record
                        $card = new Card;

                        $card->company_id = $transaction->company_id;
                        $card->user_id = $transaction->user_id;
                        $card->number = $auth->last4;
                        $card->auth_code = $auth->authorization_code;
                        $card->expiry_month = $auth->exp_month;
                        $card->expiry_year = $auth->exp_year;
                        $card->bin = $auth->bin;
                        $card->bank = $auth->bank;
                        $card->email = $user->email;
                        $card->reference = $auth->signature;
                        $card->card_type = $auth->card_type;
                        $card->save();
                    }

                    $data['status'] = 'Transaction Successful';

                    //set investment and repayment
                    $this->setFreeSubscription($transaction);

                    $data['payment_status'] = true;
                    $data['msg']  = "Your card has been added successfully and you can start using the platform. \n";
                    $data['msg'] .= " A mail will be sent to you soon. Please click the button below to continue";
                } else {
                    $data['status'] = 'Transaction Approved!';
                    $data['msg'] =  'Transaction has been approved, ';
                    $data['msg'] .= 'please see admin to reconcile the subscription';
                }

            }

            //UPDATE TRANSACTION TABLE
            $transaction->callback = 1;
            $transaction->save();

            $data['amount_paid'] = money_price($transaction->amount);

            $url = session()->pull('url');
            $data['url'] = url($url);

            return view('payment.paystatus')->with($data);
        }

        public function hrAddCard(Request $request, $domain)
        {
            $company = $request->tenant;
            //add user card

            $user_id = Auth::id();


            if(session()->exists('plan_cost'))
            {
                $staff_count =  session()->pull('staff_count');
                $frequency =    session()->pull('frequency');
                $currency =     session()->pull('currency');
                $plan_cost =    session()->pull('plan_cost');
                $plan_id =    session()->pull('plan_id');

                $reference_name = 'cacard_';
                $amount = $plan_cost;
                $description = 'Charge and Add Card for Subscription';
                $callback_url = url('hr/payment/callback');
                $slug = Str::slug($description);

            } else {

                $reference_name = 'addcard_';
                $amount = 50;
                $description = 'Add Card';
                $slug = Str::slug($description);
                $callback_url = url('hr/payment/cardcallback');

            }

            do {
                $reference = $reference_name.$user_id.time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while(!is_null($is_exist));

            //get plan details


            //SAVE INTO TRANSACTION
            $transaction = new Transaction;
            $transaction->company_id =  $company->id;
            $transaction->user_id =  $user_id;
            $transaction->plan_id =  $plan_id;
            $transaction->staff_count =  $staff_count ?? '';
            $transaction->frequency =  $frequency ?? '';
            $transaction->reference =  $reference;
            $transaction->amount =  $amount;
            $transaction->status_id =  Status::getId('initiated');
            $transaction->description  = $description;
            $transaction->slug  = $slug;
            $transaction->save();


            $payload['email'] = Auth::user()->email;
            $payload['amount'] = $amount * 100;
            $payload['reference'] = $reference;
            $payload['callback_url'] = $callback_url;


            //initialize transaction by calling paystack helper
            $paystack = new Paystack();
            $tranx = $paystack->init((object) $payload);

            if(isset($tranx->api_status)){
                session(['error'=>$tranx->msg]);
                return back();
            }

            if($tranx->status == false)
            {
                session(['error'=>$tranx->message]);
                return back();
            }

            header('Location: ' . $tranx->data->authorization_url);
            exit();
        }

        public function hrCallBack()
        {

            $data['title'] = 'Transaction Status';

            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';

            $transaction = $data['transaction'] = Transaction::where('reference',$reference)->first();

            $user = $transaction->user;
            $company = $transaction->company;

            if($transaction->callback == 1){
                session(['success'=>'Transaction Updated']);
                $data['payment_status'] = true;
                $data['status'] = 'Transaction Status';
                $data['msg']  = 'Your payment for the subscription was processed. Please click on transactions to see updates';
            } else {

                if(!$reference){
                    die('No reference supplied');
                }

                $paystack = new Paystack();
                $tranx = $paystack->verify($reference);

                if(isset($tranx->api_status)){
                    session(['error'=> $tranx->msg]);
                    return back();
                }

                $auth = $tranx->data->authorization;

                //save thirdparty and comprehensive payment into
                if('success' == $tranx->data->status){
                    //check if card exist
                    $card_exist = Card::where('number',$auth->last4)
                        ->where('email', $user->email)
                        ->where('bank',$auth->bank)
                        ->first();

                    if(!is_object($card_exist)){
                        //save card record
                        $card = new Card;

                        $card->company_id = $transaction->company_id;
                        $card->user_id = $transaction->user_id;
                        $card->number = $auth->last4;
                        $card->auth_code = $auth->authorization_code;
                        $card->expiry_month = $auth->exp_month;
                        $card->expiry_year = $auth->exp_year;
                        $card->bin = $auth->bin;
                        $card->bank = $auth->bank;
                        $card->email = $user->email;
                        $card->reference = $auth->signature;
                        $card->card_type = $auth->card_type;
                        $card->save();
                    }

                    $data['status'] = 'Transaction Successful';

                    //set investment and repayment
                    $this->setSubscription($transaction);

                    $data['payment_status'] = true;
                    $data['status'] = 'Transaction Successful';
                    $data['msg']  = "Your payment for the subscription was successful and your payment status has been updated, \n";
                    $data['msg'] .= " A mail will be sent to you soon. Please click the button below to continue";
                } else {
                    $data['status'] = 'Transaction Approved!';
                    $data['msg'] =  'Transaction has been approved, ';
                    $data['msg'] .= 'please see admin to reconcile the subscription';
                }

            }

            //UPDATE TRANSACTION TABLE
            $transaction->callback = 1;
            $transaction->save();

            $data['amount_paid'] = money_price($transaction->amount);

            $data['url'] = url('hr/billing');

            return view('payment.paystatus')->with($data);
        }

        public function hrCardCallBack()
        {
            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';

            $data['title'] = 'Payment Confirmation';

            $transaction = $data['transaction'] = Transaction::where('reference',$reference)->first();

            $tranx_user = $transaction->user;

            $amount = $transaction->amount;
            $data['payment_icon'] = asset('img/success.svg');

            if($transaction->callback == 1){
                session(['success'=>'Transaction Updated']);
                $data['payment_status'] = true;
                $data['status'] = 'Transaction Status';
                $data['msg']  = 'Your card was added successfully. Please click on transactions to see updates';
            } else {

                if(!$reference){ die('No reference supplied'); }

                $paystack = new Paystack();
                $tranx = $paystack->verify($reference);

                if(isset($tranx->api_status)){
                    session(['error'=>$tranx->msg]);
                    return back();
                }

                $auth = $tranx->data->authorization;

                if('success' == $tranx->data->status){ // transaction was successful...
                    // please check other things like whether you already gave value for this ref
                    // if the email matches the customer who owns the product etc Give value
                    if($tranx->data->customer->email == strtolower($transaction->user->email)){

                        //save card record
                        $card = new Card;

                        $card->user_id = $transaction->user_id;

                        $card->number = $auth->last4;
                        $card->auth_code = $auth->authorization_code;
                        $card->expiry_month = $auth->exp_month;
                        $card->expiry_year = $auth->exp_year;
                        $card->bin = $auth->bin;
                        $card->bank = $auth->bank;
                        $card->email = $tranx_user->email;
                        $card->reference = $auth->signature;
                        $card->card_type = $auth->card_type;
                        $card->save();

                        //save revenue
                        //UPDATE TRANSACTION TABLE
                        $transaction->status_id = Status::getId('success');
                        $transaction->save();

                        $data['status'] = 'Transaction Successful!';
                        $data['amount_paid'] = money_price($amount);
                        $data['payment_status'] = true;
                        $data['msg'] ='Card added successfully';
                        $data['payment_icon'] = asset('img/success.svg');

                    } else {

                        $data['status'] = 'Transaction Approved!';
                        $data['payment_icon'] = asset('img/failed.svg');
                        $data['amount_paid'] = money_price($amount);
                        $data['msg'] ='Unable to reconcile payment, please see admin for reconciliation';

                    }

                } else {
                    $data['status'] = 'Transaction Failed!';
                    $data['amount_paid'] = money_price($amount);
                    $data['msg'] ='Please try again later!';
                    $data['payment_icon'] = asset('img/failed.svg');
                }
                // }
            }

            //UPDATE TRANSACTION TABLE
            $transaction->callback = 1;
            $transaction->save();

            $data['amount_paid'] = money_price($transaction->amount);
            $data['url'] = url('payment');

            return view('payment.paystatus')->with($data);
        }

        public function hrCourseAddCard(Request $request, $domain, $course_id)
        {

            $company = $request->tenant;
            $user_id = Auth::id();

            if(session()->exists('course_cost'))
            {
                $license_count =  session()->pull('license_count');
                $reference_name = 'add_card_course_';
                $amount = session()->pull('course_cost');
                $callback_url = url('hr/payment/course/callback');
            } else {
                session(['error'=>'License count missing for the purchase!']);
                return redirect('hr/course/detail/'.$course_id);
            }


            do {
                $reference = $reference_name.$user_id.time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while(!is_null($is_exist));

            //get plan details


            //SAVE INTO TRANSACTION
            $transaction = new Transaction;
            $transaction->company_id =  $company->id;
            $transaction->user_id =  $user_id;
            $transaction->course_id =  $course_id;
            $transaction->staff_count =  $license_count ?? '';
            $transaction->reference =  $reference;
            $transaction->amount =  $amount;
            $transaction->status_id =  Status::getId('initiated');
            $transaction->description  = 'Charge and Add Card For Library Course';
            $transaction->save();


            $payload['email'] = Auth::user()->email;
            $payload['amount'] = $amount * 100;
            $payload['reference'] = $reference;
            $payload['callback_url'] = $callback_url;


            //initialize transaction by calling paystack helper
            $paystack = new Paystack();
            $tranx = $paystack->init((object) $payload);

            if(isset($tranx->api_status)){
                session(['error'=>$tranx->msg]);
                return back();
            }

            header('Location: ' . $tranx->data->authorization_url);
            exit();
        }

        public function hrCourseCallBack()
        {

            $data['title'] = 'Transaction Status';

            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';

            $transaction = $data['transaction'] = Transaction::where('reference',$reference)->first();

            $user = $transaction->user;
            $company = $transaction->company;
            $course = $transaction->course;

            if($transaction->callback == 1){
                session(['success'=>'Transaction Updated']);
                $data['payment_status'] = true;
                $data['status'] = 'Transaction Status';
                $data['msg']  = 'Your payment for the course was processed. Please click on transactions to see updates';
            } else {

                if(!$reference){
                    die('No reference supplied');
                }

                $paystack = new Paystack();
                $tranx = $paystack->verify($reference);

                if(isset($tranx->api_status)){
                    session(['error'=> $tranx->msg]);
                    return back();
                }

                $auth = $tranx->data->authorization;

                //save thirdparty and comprehensive payment into
                if('success' == $tranx->data->status){
                    //check if card exist
                    $card_exist = Card::where('number',$auth->last4)
                        ->where('email', $user->email)
                        ->where('bank',$auth->bank)
                        ->first();

                    if(!is_object($card_exist)){
                        //save card record
                        $card = new Card;

                        $card->company_id = $transaction->company_id;
                        $card->user_id = $transaction->user_id;
                        $card->number = $auth->last4;
                        $card->auth_code = $auth->authorization_code;
                        $card->expiry_month = $auth->exp_month;
                        $card->expiry_year = $auth->exp_year;
                        $card->bin = $auth->bin;
                        $card->bank = $auth->bank;
                        $card->email = $user->email;
                        $card->reference = $auth->signature;
                        $card->card_type = $auth->card_type;
                        $card->save();
                    }

                    //set investment and repayment
                    $this->getCourse($transaction);

                    $data['payment_status'] = true;
                    $data['status'] = 'Transaction Successful';
                    $data['msg']  = 'Your payment for the course was successful and your payment status';
                    $data['msg'] .= ' has been updated, <br> A mail will be sent to you soon. Please click the button below to continue';
                } else {
                    $data['status'] = 'Transaction Approved!';
                    $data['msg'] =  'Transaction has been approved, ';
                    $data['msg'] .= 'please see admin to reconcile the purchase';
                }

            }

            //UPDATE TRANSACTION TABLE
            $transaction->callback = 1;
            $transaction->save();

            $data['amount_paid'] = money_price($transaction->amount);

            $data['url'] = url('hr/courses');

            return view('payment.paystatus')->with($data);
        }

        public function hrCourseChargeCard(Request $request, $domain, $card_id, $course_id)
        {
            //check if user has added a card
            $company = $request->tenant;
            $user = Auth::user();
            $card = Card::find($card_id);

            if(session()->exists('course_cost'))
            {
                $staff_count =  session()->pull('license_count');
                $reference_name = 'charge_card_course_';
                $amount = session()->pull('course_cost');
            } else {
                session(['error'=>'License count missing for the purchase!']);
                return redirect('hr/course/detail/'.$course_id);
            }


            do {
                $reference = $reference_name.$user->id.time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while(!is_null($is_exist));


            $transaction = new Transaction;
            $transaction->user_id =  $user->id;
            $transaction->company_id =  $company->id;
            $transaction->course_id =  $course_id;
            $transaction->staff_count =  $staff_count;
            $transaction->reference =  $reference;
            $transaction->amount =  $amount;
            $transaction->status_id =  Status::getId('initiated');
            $transaction->description  = 'Buy Library Course';
            $transaction->save();


            $postdata['email'] = $card->email;
            $postdata['amount'] = $amount * 100; //in kobo
            $postdata['auth_code'] = $card->auth_code;
            $postdata['reference'] = $reference;

    //        dd($postdata);

            //call paystack charge
            $paystack = new Paystack();
            $tranx = $paystack->charge((object) $postdata);

            if(isset($tranx->api_status)){
                session(['error'=>$tranx->msg]);
                return back();
            }

            if(!$tranx->status){

                $transaction->description   =  $tranx->message;
                $transaction->status_id       =  Status::getId('failed');
                $transaction->save();

                session(['error'=>$tranx->message]);
                return redirect('hr/course/detail/'.$course_id);

            } else {

                if('success' == $tranx->data->status){ // transaction was successful...

                    $this->getCourse($transaction);
                    session(['success'=>'Course bought and assigned successfully']);
                    return redirect('hr/course/detail/'.$course_id);

                } else if ($tranx->data->status == 'failed') {

                    $transaction->description =  $tranx->data->gateway_response;
                    $transaction->status_id     =  Status::getId('failed');
                    $transaction->save();

                    session(['error'=>'Payment Failed: '.$tranx->data->gateway_response]);
                    return redirect('hr/course/detail/'.$course_id);
                }
            }

        }

        public function hrSubscriptionChargeCard(Request $request, $domain, $card_id)
        {
            //check if user has added a card
            $company = $request->tenant;
            $user = Auth::user();
            $card = Card::find($card_id);

            if(session()->exists('plan_cost'))
            {
                $staff_count =  session()->pull('staff_count');
                $frequency =    session()->pull('frequency');
                $currency =     session()->pull('currency');
                $plan_cost =    session()->pull('plan_cost');
                $plan_id =    session()->pull('plan_id');

                $reference_name = 'cacard_';
                $amount = $plan_cost;
                $description = 'Charge Card for Subscription';

            } else {
                session(['error'=>'Plan cost missing!']);
                return redirect('hr/billing');
            }


            do {
                $reference = $reference_name.$user->id.time();
                $is_exist = Transaction::where('reference', $reference)->first();
            } while(!is_null($is_exist));


            //SAVE INTO TRANSACTION
            $transaction = new Transaction;
            $transaction->company_id =  $company->id;
            $transaction->user_id =  $user->id;
            $transaction->plan_id =  $plan_id;
            $transaction->staff_count =  $staff_count ?? '';
            $transaction->frequency =  $frequency ?? '';
            $transaction->reference =  $reference;
            $transaction->amount =  $amount;
            $transaction->status_id =  Status::getId('initiated');
            $transaction->description  = $description;
            $transaction->save();


            $postdata['email'] = $card->email;
            $postdata['amount'] = $amount * 100; //in kobo
            $postdata['auth_code'] = $card->auth_code;
            $postdata['reference'] = $reference;

            //call paystack charge
            $paystack = new Paystack();
            $tranx = $paystack->charge((object) $postdata);

            if(isset($tranx->api_status)){
                session(['error'=>$tranx->msg]);
                return back();
            }

            if(!$tranx->status){

                $transaction->description   =  $tranx->message;
                $transaction->status_id       =  Status::getId('failed');
                $transaction->save();

                session(['error'=>$tranx->message]);
                return redirect('hr/billing');

            } else {

                if('success' == $tranx->data->status){ // transaction was successful...

                    $this->setSubscription($transaction);
                    session(['success'=>'Subscription renewed successfully']);
                    return redirect('hr/billing');

                } else if ($tranx->data->status == 'failed') {

                    $transaction->description =  $tranx->data->gateway_response;
                    $transaction->status_id     =  Status::getId('failed');
                    $transaction->save();

                    session(['error'=>'Payment Failed: '.$tranx->data->gateway_response]);
                    return redirect('hr/billing');
                }
            }

        }

        protected function setSubscription(Transaction $transaction)
        {
            $user = Auth::user();
            $subscription = new Subscription();
            $subscription->company_id   = $transaction->company_id;
            $subscription->plan_id      = $transaction->plan_id;
            $subscription->staff_count  = $transaction->staff_count;
            $subscription->frequency    = $transaction->frequency;
            $subscription->cost    = $transaction->amount;
            $subscription->startdate    = date('Y-m-d');

            //get frequency
            switch ($transaction->frequency)
            {
                case 'annual':
                    $enddate = CarbonImmutable::now()->add(365, 'day');
                    break;

                case 'biannual':
                    $enddate = CarbonImmutable::now()->add(182, 'day');
                    break;

                case 'quarter':
                    $enddate = CarbonImmutable::now()->add(90, 'day');
                    break;
            }

            $subscription->enddate = $enddate;
            $subscription->save();

            //update subscription
            $transaction->subscription_id = $subscription->id;
            $transaction->save();

            $company = Company::find($transaction->company_id);

            if(is_object($company))
            {
             $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->domain == "providusacademy") {
                    $loginUrl = 'https://lms.providusbank.com/login';
                }

            } else {
             $loginUrl = 'https://' . config('app.domain') . '/login';

            }


            //send mail to user
            $msg = Emailcontent::getContent('new-subscription');
            $msg = str_replace('{{staff_count}}', $transaction->staff_count, $msg);
            $msg = str_replace('{{frequency}}', $transaction->frequency, $msg);
            $msg = str_replace('{{cost}}', money_price($transaction->amount), $msg);
            $msg = str_replace('{{startdate}}', date('Y-m-d'), $msg);
            $msg = str_replace('{{enddate}}', $enddate, $msg);
            $msg = str_replace('{{login}}', $loginUrl, $msg);


            $mail = new Mail;
            $mail->subject = 'New Subscription';
            $mail->to = $user->email;
            $mail->content =  $msg;
            $mail->company_id = $company->id;
            $mail->save();
            SendEmail::dispatch($mail);



            //send mail to admin
            $msg = Emailcontent::getContent('new-subscription-admin');
            $msg = str_replace('{{company}}', $company->name ?? '', $msg);
            $msg = str_replace('{{staff_count}}', $transaction->staff_count, $msg);
            $msg = str_replace('{{frequency}}', $transaction->frequency, $msg);
            $msg = str_replace('{{cost}}', money_price($transaction->amount), $msg);
            $msg = str_replace('{{startdate}}', date('Y-m-d'), $msg);
            $msg = str_replace('{{enddate}}', $enddate, $msg);


            $mail = new Mail;
            $mail->subject = 'New Subscription';
            $mail->to = Setting::getValue('admin_email');
            $mail->content =  $msg;
            $mail->company_id = $company->id;
            $mail->save();
            SendEmail::dispatch($mail);


            //UPDATE TRANSACTION TABLE
            $transaction->status_id = Status::getId('success');
            $transaction->save();
        }

        protected function setFreeSubscription(Transaction $transaction)
        {
            $user = $transaction->user;
            $subscription = $transaction->subscription;
            $company = $transaction->company;

            //send mail to admin
            $msg = Emailcontent::getContent('new-subscription-admin');
            $msg = str_replace('{{company}}', $company->name ?? '', $msg);
            $msg = str_replace('{{staff_count}}', $transaction->staff_count, $msg);
            $msg = str_replace('{{frequency}}', $transaction->frequency, $msg);
            $msg = str_replace('{{cost}}', money_price($transaction->amount), $msg);
            $msg = str_replace('{{startdate}}', $subscription->startdate, $msg);
            $msg = str_replace('{{enddate}}', $subscription->enddate, $msg);


            $mail = new Mail;
            $mail->subject = 'Free Subscription';
            $mail->to = Setting::getValue('admin_email');
            $mail->content =  $msg;
            $mail->company_id = $company->id;
            $mail->save();
            SendEmail::dispatch($mail);


            //UPDATE TRANSACTION TABLE
            $transaction->status_id = Status::getId('success');
            $transaction->save();
        }

        protected function getCourse(Transaction $transaction)
        {
            $user = $transaction->user;

            //assign course to company
            $assign = new Course_company();
            $assign->company_id = $transaction->company_id;
            $assign->license_count = $transaction->staff_count;
            $assign->course_id = $transaction->course_id;
            $assign->save();

            //UPDATE TRANSACTION TABLE
            $transaction->course_company_id = $assign->id;
            $transaction->status_id     =  Status::getId('success','txn');
            $transaction->save();
        }

        public function event()
        {
            // only a post with paystack signature header gets our attention
            if ((strtoupper($_SERVER['REQUEST_METHOD']) != 'POST' ) || !array_key_exists('HTTP_X_PAYSTACK_SIGNATURE', $_SERVER) )
                exit();

            // Retrieve the request's body
            $input = @file_get_contents("php://input");

            // validate event do all at once to avoid timing attack
            if($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] !== hash_hmac('sha512', $input, getConfig('app.paystack_sk'))){
                exit();
            }

            http_response_code(200);

            // parse event (which is json string) as object
            // Do something - that will not take long - with $event
            $event = json_decode($input);


            switch($event->event){
                // charge.success
                case 'transfer.success':
                    //GET CUSTOMER email FROM PAYSTACK
                    $transfer_code = $event->data->transfer_code;

                    //pull up transaction
                    $transaction = Transaction::where('transfer_code',$transfer_code)->first();

                    if(is_object($transaction)){
                        //GET USER FROM CUSTOMER CODE RETURNED BY PAYSTACK
                        if(is_object($transaction->loan)){
                            $loan = $transaction->loan;
                            $loan->status_id = Status::getId('approved');
                            $loan->save();
                        }

                        //update transaction
                        $transaction->status_id = Status::getId('success');
                        $transaction->description='Loan approved and dissbursed at '.date('Y-m-d');
                        $transaction->save();
                    }


                    //LOG EVENT
                    $jsonstring = json_encode($event, true);

                    $webhook = new Webhook;
                    $webhook->loan_id = $transaction->loan_id;
                    $webhook->reference = $event->data->reference;
                    $webhook->status = $event->data->status;
                    $webhook->domain = $event->data->domain;
                    $webhook->data = $jsonstring;
                    $webhook->save();
                    break;
            }

            exit();
        }
}
