<?php

namespace App\Jobs;

use App\Models\Certificate;
use App\Models\Certificate_user;
use App\Models\Mail;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Exceptions\PageException;

class GenerateCertificate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance. 
     *
     * @return void
     */
    public $certUser;


    public function __construct(Certificate_user $cuser)
    {
        $this->certUser = $cuser;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $certUser = Certificate_user::where('id', $this->certUser->id)
            ->has('user')
            ->first();

        $file_name = $certUser->filename;
        $url = $certUser->url;
        $user = $certUser->user;
        $course = $certUser->course;
        $company = $certUser->company;
        $cert_path = public_path($certUser->path);

        if ($company->domain == 'dataleum') {
            exit();
        }

        // Log::info($file_name);
        if (!is_file($file_name)) {

            try {
                // Log::info('Generating certificate for user: ' . $user->email . '  ' . $url);
                $name = PDF::loadFile($url);
                $name->setPaper('a4');
                $name->setOption('page-offset', 0);
                $name->setOrientation('landscape');
                $name->setOption('encoding', 'UTF-8');
                $name->setOption('margin-top', 0);
                $name->setOption('viewport-size', '1280x1024'); 
                $name->setOption('margin-bottom', 0);
                $name->save($file_name);
                chmod($file_name, 0777);
            } catch (\Throwable $e) {
                throw new PageException($e);
            }
        }

        // if ($company->send_certificate == 0) {
        //     exit();
        // }

        // Log::info('log before certificate mail goes out:');

        $mail = new Mail;
        $mail->subject = 'Certificate of Completion';
        $mail->to = $user->email;
        $mail->company_id = $company->id;
        $message = "Hello " . $user->firstname . ' ' . $user->lastname . ",<br>";
        $message .= "You have just completed a course on " . $company->name . " LMS, see certificate attached below...<br><br>";
        $message .= "Course: " . $course->name . " <br>";


        $mail->content = $message;
        $mail->template = $file_name;
        $mail->save();

        SendAttachment::dispatch($mail);
    }
}
