<?php

namespace App\Console\Commands;

use App\Jobs\SendEmail;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Status;
use App\Models\Subscription;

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
            ->has('company')
            ->whereNotNull('staff_count')
            ->get();


        if(!is_null($subscription))
        {
            foreach ($subscription as $item)
            {
                $days = days_between($today, $item->enddate);

                $subject = 'Upcoming Invoice';

                $company = $item->company;

                //calculate amount based on current subscription staff count
                $company_plan = Plan::where('min_staff','>=',$item->staff_count)
                    ->where('max_staff','<=',$item->staff_count)
                    ->first();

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

                    $msg = Emailcontent::getContent('invoice-notification');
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

        $data['status'] = true;
        echo json_encode($data);
    }
}
