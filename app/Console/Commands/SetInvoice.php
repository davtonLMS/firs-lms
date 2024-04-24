<?php

namespace App\Console\Commands;

use App\Jobs\SendAttachment;
use App\Jobs\SendEmail;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Status;
use App\Models\Subscription;

use App\Models\Transaction;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SetInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:setinvoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate invoice for pending subscriptions';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //get due loans
        $today = date('Y-m-d');
        $unpaid_status_id = Status::getId('unpaid');

        $subscription = Subscription::where(DB::raw("DATEDIFF(enddate,'".$today."')"),'<=','7')
            ->orderBy('id', 'desc')
            ->groupBy('company_id')
            ->has('company')
            ->whereNotNull('staff_count')
            ->dd();


        if(!is_null($subscription))
        {
            foreach ($subscription as $item)
            {
                $days = days_between($today, $item->enddate);

                if(in_array($days,['7','3']))

                $subject = 'Upcoming Invoice';

                $company = $item->company;

                //calculate amount based on current subscription staff count
                $all_plan = Plan::all();
                foreach ($all_plan as $all){
                    if($item->staff_count >= $all->min_staff  &&  $item->staff_count <= $all->max_staff)
                    {
                        $company_plan = Plan::find($all->id);
                    }
                }

                if(is_object($company_plan))
                {
                    switch ($item->frequency)
                    {
                        case 'quarter':
                            $amount = ($company_plan->annual_cost / 4) * $item->staff_count;
                            break;

                        case 'biannual':
                            $amount = ($company_plan->annual_cost / 2) * $item->staff_count;
                            break;

                        case 'annual':
                            $amount = $company_plan->annual_cost * $item->staff_count;
                            break;

                        default:
                            $amount = $company_plan->annual_cost * $item->staff_count;
                            break;
                    }




                    //insert invoice
                    do {
                        $reference = 'dvl'.time();
                        $is_exist = Invoice::where('reference', $reference)->first();
                    } while(!is_null($is_exist));

                    $invoice  = new Invoice();
                    $invoice->reference = $reference;
                    $invoice->company_id = $company->id;
                    $invoice->plan_id = $company_plan->id;
                    $invoice->frequency = $item->frequency;
                    $invoice->status_id = $unpaid_status_id;
                    $invoice->startdate = $today;
                    $invoice->enddate = $item->enddate;
                    $invoice->amount = $amount;
                    $invoice->save();

                    //generate pdf
                    $path = base_path('public/invoicepdfs/');
                    $url = url('invoice/view/'.$invoice->id);
                    $file_name = $path.$reference.'.pdf';
                    PDF::loadFile($url)->save($file_name);


                        $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                    if ($company->domain == "providusacademy") {
                        $loginUrl = 'https://lms.providusbank.com/login';
                    }


                    //send mail
                    $msg = Emailcontent::getContent('invoice-notification');
                    $msg = str_replace('{{name}}', $company->name, $msg);
                    $msg = str_replace('{{days}}', $days, $msg);
                    $msg = str_replace('{{duedate}}', date('Y-m-d',strtotime($item->enddate)), $msg);
                    $msg = str_replace('{{staff_count}}', $item->staff_counnt, $msg);
                    $msg = str_replace('{{amount}}', money_price($amount), $msg);
                    $msg = str_replace('{{login}}', $loginUrl, $msg);

                    //send email
                    $mailer = new Mail();
                    $mailer->subject = 'Invoice Notification';
                    $mailer->to = $company->email;
                    $mailer->content = $msg;
                    $mailer->template = $file_name;
                    $mailer->save();
                    SendAttachment::dispatch($mailer);
                }

            }
        }

    }
}
