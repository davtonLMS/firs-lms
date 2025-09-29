<?php

namespace App\Services;

use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;

class MailerService
{


    public function __construct(protected Emailcontent $emailer) {}

    public function sendTrialExpiryEmailToHR(Company $company)
    {

        $companyHr = $company->users()->where('role_id', Role::getId('hr'))->first();
        $totalStaff = $company->staffs()->count();
        $currentSubPlan = $company->currentExpiredSubscription();

        // dd($companyHr->email);

        try {
            //send email
            $mail = new Mail;
            $mail->subject = 'Free Trial Expired: ' . getConfig('app.name');
            $mail->to = $companyHr->email;
            $mail->company_id = $company->id;
            $mail->template = '';
            $user_name =  $companyHr->firstname;


            $msg = Emailcontent::getContent('expired-free-trial');
            $msg = str_replace('{{name}}', $user_name, $msg);
            $msg = str_replace('{{staff_count}}', $totalStaff, $msg);
            $msg = str_replace('{{support_email}}', "info@davtonlearn.com", $msg);


            if ($currentSubPlan) {
                $startDate = $currentSubPlan->startdate;
                $endDate = $currentSubPlan->enddate;

                $msg = str_replace('{{startdate}}', $startDate, $msg);
                $msg = str_replace('{{enddate}}', $endDate, $msg);
            }


            $mail->content = $msg;
            $mail->save();

            // dd($mail);

            SendEmail::dispatch($mail);
            //code...
        } catch (\Throwable $e) {
            //throw $th;
            dd($e->getMessage());
        }
    }
}
