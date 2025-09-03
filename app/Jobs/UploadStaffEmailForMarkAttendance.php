<?php

namespace App\Jobs;

use App\Exceptions\PageException;
use App\Models\Company;
use App\Models\TrainingCalenderStaff;
use App\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Training;
use App\Models\Trainingcalender;
use App\Models\Mail;

class UploadStaffEmailForMarkAttendance implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public int $companyId, public string $email, public int $tcid, public int $cid)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $companyId = $this->companyId;
        $email = $this->email;
        $tcid = $this->tcid;
        $cid = $this->cid;

        $training = Training::find($cid);
        $trainingCalender = TrainingCalender::find($tcid);
        if ($this->batch()?->cancelled()) {
            return;
        }

        try {
            $user =  User::where("email", $email)->first();

            if (!$user) {
                Log::info("User record not found");
                $key = "missing_emails_batch_" . $this->batchId;
                Cache::push($key, $this->email);
                return;
            }

            $is_exist = TrainingCalenderStaff::where('user_id', $user->id)
                ->where('trainingcalender_id', $tcid)
                ->where('training_id', $cid)
                ->first();


            if (!$is_exist) {

                $trainingStaff = new TrainingCalenderStaff();
                $trainingStaff->trainingcalender_id = $tcid;
                $trainingStaff->user_id = $user->id;
                $trainingStaff->training_id = $cid;
                $trainingStaff->save();

                if ($user && $training && $trainingCalender) {
                    $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                    $emailContent .= "You have been enrolled in a training session. See details below:<br><br>";
                    $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                    $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                    $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                    $mailer = new Mail();
                    $mailer->subject = 'Training Enrollment Notification';
                    $mailer->to = $user->email;
                    $mailer->content = $emailContent;
                    $mailer->company_id = $trainingCalender->company_id;
                    $mailer->save();

                    SendEmail::dispatch($mailer);
                    Log::info("Enrollment email sent to {$user->email} for training: {$training->title}");
                } else {
                    Log::warning("Could not send enrollment email to user ID: {$user->id} – data missing");
                }
            }
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
