<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Email_notification_user;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use App\Exceptions\PageException;

use App\Models\Mail as Mailer;

use App\Mail\GeneralMail;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;


class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $mail;


    public function __construct(Mailer $mail)
    {
        $this->mail = $mail;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $mailer = Mailer::find($this->mail->id);

        $company = Company::find($mailer->company_id);

        // dd($mailer, $company);

        // Log::info('Email Job file company: ' . $company);
        $emaildata['subject'] = $mailer->subject;

        $emaildata['msg'] = $mailer->content;

        if (is_object($company)) {
            $emaildata['company'] = $company->domain;
            if ($company->url != "") {
                Config::set('app.name', $company->name);
            }
        }

        $emaildata['template'] = "emails.default";
        if ($mailer->template != "") {
            $emaildata['template'] = "emails." . $mailer->template;
        }

        $emaildata['msg'] = $mailer->content;

        // Log::info('Email Job file emaildata:', $emaildata);
        //get email notification status Solomon123

        try {
            $emailNotificationUser = Email_notification_user::where('user_id', $mailer->user_id)
                ->where('email_notification_id', $mailer->email_notification_id)
                ->first();


            if (is_object($emailNotificationUser)) {
                $this->mail->status = 2;
                $this->mail->save();
            } else {

                // Mail::to($mailer->to)->send(new GeneralMail($emaildata));
                Mail::to('solomon@davtonlearn.com')->send(new TestMail('Solomon'));

                $this->mail->status = 1;
                $this->mail->save();
            }
        } catch (\Throwable $e) {
            throw new PageException($e);
        }
    }
}
