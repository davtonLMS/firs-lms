<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;

class CustomResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    var $token = "";
    public function __construct($token)
    {
        $this->token = $token;
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable) 
    {
//dd($notifiable);
        $company = Company::find($notifiable->company_id); 
        $address = "lms@firs.gov.ng";
        $name = "FIRS LMS";
        $append = "password/reset/".$this->token."?email=".$notifiable->email;
        // $loginUrl = "https://".$company->domain.".davtonlms.com/".$append;
        $loginUrl = "https://learning.firs.gov.ng/".$append;
        if($company->url != "") {
            Config::set('app.name', $company->name." LMS");
            $name = $company->name;
            $loginUrl = $company->url."/".$append;
        }

        $firstline = "You are receiving this email because we received a password reset request for your account.";
        $action = "Reset Password";
        $secondLine = "This password reset link will expire in 60 minutes.";
        $thirdline = "If you did not request a password reset, no further action is required.";
        return (new MailMessage)
                    ->subject("Reset Password Notification")
                    ->from($address, $name)
                    ->line($firstline)
                    ->action($action, url($loginUrl))
                    ->line($secondLine)
                    ->line(" ")
                    ->line($thirdline);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
