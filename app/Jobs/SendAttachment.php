<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


use App\Models\Mail as Mailer;

use App\Mail\GeneralMail;

use Illuminate\Support\Facades\Mail;


class SendAttachment implements ShouldQueue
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
        $emaildata['subject'] = $mailer->subject;
        $emaildata['msg'] = $mailer->content;
        $emaildata['attachedfile'] = $mailer->template;

        Mail::to($mailer->to)->send(new GeneralMail($emaildata));

        $this->mail->status = 1;
        $this->mail->save();

    }
}
