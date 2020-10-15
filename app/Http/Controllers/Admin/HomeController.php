<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\PageException;
use App\Http\Controllers\Controller;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Course;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subscription;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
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
    public function index()
    {
//        try
//        {
//
//
//            $this->data['company_count'] = Company::count();
//            $this->data['courses_count'] = Course::count();
//            $this->data['user_count'] = User::count();
//            $role_id = Role::getId('staff');
//            $this->data['staff_count'] = User::where('role_id',$role_id)->count();
//
//            return view('admin.home.admin_home')->with($this->data);
//        } catch (\Exception $e){
//            throw new PageException($e);
//        }


        $today = date('Y-m-d');
        $unpaid_status_id = Status::getId('unpaid');

        $subscription = Subscription::where(DB::raw("DATEDIFF(enddate,'".$today."')"),'<=','7')
            ->orderBy('id', 'desc')
            ->whereNotNull('staff_count')
            ->has('company')
            ->get();


        if(!is_null($subscription))
        {
            foreach ($subscription as $item)
            {
                $days = days_between($today, $item->enddate);

                $subject = 'Upcoming Invoice';

                $company = $item->company;

                dd($item->staff_count);

                //calculate amount based on current subscription staff count
                $company_plan = Plan::where('min_staff','>=',$item->staff_count)
                    ->where('max_staff','<=',$item->staff_count)
                    ->dd();

                if(is_object($company_plan))
                {
                    switch ($item->frequency)
                    {
                        case 'quarter':
                            $amount = $company_plan->annual_cost / 4;
                            break;

                        case 'biannual':
                            $amount = $company_plan->annual_cost / 2;
                            break;

                        case 'annual':
                            $amount = $company_plan->annual_cost;
                            break;

                        default:
                            $amount = $company_plan->annual_cost;
                            break;
                    }

                    $msg = Emailcontent::getContent('notify-charge');
                    $msg = str_replace('{{name}}', $company->name, $msg);
                    $msg = str_replace('{{days}}', $days, $msg);
                    $msg = str_replace('{{duedate}}', date('Y-m-d',strtotime($item->enddate)), $msg);
                    $msg = str_replace('{{staff_count}}', $item->staff_counnt, $msg);
                    $msg = str_replace('{{amount}}', money_price($amount), $msg);

                    //send email
                    $mailer = new Mail();
                    $mailer->subject = $subject;
                    $mailer->to = $company->email;
                    $mailer->content = $msg;
                    $mailer->save();
                    SendEmail::dispatch($mailer);


                    //insert invoice
                    $invoice  = new Invoice();
                    $invoice->company_id = $company->id;
                    $invoice->status_id = $unpaid_status_id;
                    $invoice->startdate = $today;
                    $invoice->enddate = $item->enddate;
                    $invoice->amount = $amount;
                    $invoice->save();

                }

            }
        }
    }
}
