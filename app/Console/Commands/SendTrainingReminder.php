<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Training;
use App\Models\TrainingCalenderStaff;
use Illuminate\Support\Facades\Log;
use App\Models\Mail;
use App\Jobs\SendEmail;

class SendTrainingReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:trainingreminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminder to users 1 hour before training';

    /**
     * Execute the console command.
     *
     * @return int
     */
    // public function handle()
    // {
    //     // Adjust field names as needed
    //     // $now = Carbon::now();
    //     // $today = $now->toDateString();
    //     // $oneHourFromNow = $now->copy()->addHour()->format('H:i:s');

    //     // // $trainings = Training::whereDate('start_date', $today)
    //     // //     ->whereTime('start_time', $oneHourFromNow)
    //     // //     ->with(['trainingCalender', 'students'])
    //     // //     ->get();
    //     // //   Log::info("Sending reminder function ran here for training at {$today} and time {$oneHourFromNow}");
    //     // $TrainingCalenderStaff = TrainingCalenderStaff::whereHas('training', function ($query) use ($today, $oneHourFromNow) {
    //     //     $query->whereDate('start_date', $today)
    //     //         ->whereRaw("start_time = ?", [$oneHourFromNow]);
    //     // })
    //     //     ->with(['users', 'training', 'trainingCalender']) // Eager-load user and training
    //     //     ->get();


    //     $now = now();
    //     $oneHourFromNow = $now->copy()->addHour();
    //     $fromTime = $oneHourFromNow->copy()->subMinutes(5)->format('H:i:s');
    //     $toTime = $oneHourFromNow->copy()->addMinutes(5)->format('H:i:s');

    //     $today = $now->toDateString();

    //     // Log::info("Sending reminder between {$fromTime} and {$toTime} on {$today}");

    //     $TrainingCalenderStaff = TrainingCalenderStaff::whereHas('training', function ($query) use ($today, $fromTime, $toTime) {
    //         $query->whereDate('start_date', $today)
    //             ->whereBetween('start_time', [$fromTime, $toTime]);
    //     })
    //         ->with(['users', 'training', 'trainingCalender'])
    //         ->get();


    //     foreach ($TrainingCalenderStaff as $student) {
    //         $training = $student->training;
    //         $user = $student->users;
    //         $trainingCalender = $student->trainingCalender;

    //         if ($user && $training) {

    //             //send email
    //             $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
    //             $emailContent .= "You have a training scheduled soon. See details below...<br><br>";
    //             $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
    //             $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
    //             $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

    //             $mailer = new Mail();
    //             $mailer->subject = 'Training Reminder';
    //             $mailer->to = $user->email;
    //             $mailer->content = $emailContent;
    //             $mailer->company_id = $trainingCalender->company_id;
    //             $mailer->save();
    //             SendEmail::dispatch($mailer);
    //             // Send email to the user
    //             Log::info("Sending reminder to {$user->email} for training: {$training->title}");
    //         } else {
    //             // $this->error("User or training not found for student ID: {$TrainingCalenderStaff->id}");
    //             Log::info("User or training not found for TrainingCalenderStaff ID: {$student->id}");
    //         }
    //     }

    //     // return Command::SUCCESS;
    // }

    public function handle()
    {
        $now = now();

        // --- 1 HOUR Reminder ---
        $oneHourFromNow = $now->copy()->addHour();
        $this->sendRemindersBetweenTime($oneHourFromNow, 5, '1-hour');

        // --- 24 HOURS Reminder ---
        $twentyFourHoursFromNow = $now->copy()->addDay(); // add 24 hours
        $this->sendRemindersBetweenTime($twentyFourHoursFromNow, 5, '24-hour');
    }


    private function sendRemindersBetweenTime($timeToCheck, $rangeInMinutes = 5, $type = '')
    {
        $fromTime = $timeToCheck->copy()->subMinutes($rangeInMinutes)->format('H:i:s');
        $toTime = $timeToCheck->copy()->addMinutes($rangeInMinutes)->format('H:i:s');
        $date = $timeToCheck->toDateString();

        // Log::info("Running {$type} reminder between {$fromTime} and {$toTime} on {$date}");

        $TrainingCalenderStaff = TrainingCalenderStaff::whereHas('training', function ($query) use ($date, $fromTime, $toTime) {
            $query->whereDate('start_date', $date)
                ->whereBetween('start_time', [$fromTime, $toTime]);
        })
            ->with(['users', 'training', 'trainingCalender'])
            ->get();

        foreach ($TrainingCalenderStaff as $student) {
            $training = $student->training;
            $user = $student->users;
            $trainingCalender = $student->trainingCalender;

            if ($user && $training) {
                $emailContent = 'Hello ' . $user->firstname . ' ' . $user->lastname . ',<br><br>';
                $emailContent .= "You have a training scheduled " . ($type == '24-hour' ? "tomorrow" : "soon") . ". See details below:<br><br>";
                $emailContent .= 'Training: <b>' . $training->title . '</b><br>';
                $emailContent .= 'Date: <b>' . $training->start_date . '</b><br>';
                $emailContent .= 'Time: <b>' . $training->start_time . '</b><br>';

                $mailer = new Mail();
                $mailer->subject = 'Training Reminder';
                $mailer->to = $user->email;
                $mailer->content = $emailContent;
                $mailer->company_id = $trainingCalender->company_id;
                $mailer->save();

                SendEmail::dispatch($mailer);
                Log::info("{$type} reminder sent to {$user->email} for training: {$training->title}");
            } else {
                Log::warning("User or training not found for TrainingCalenderStaff ID: {$student->id}");
            }
        }
    }
}
