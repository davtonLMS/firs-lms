<?php

namespace App\Console\Commands;

use App\Jobs\SendAttachment;
use App\Jobs\SendEmail;
use App\Models\Course;
use App\Models\Course_user;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Status;
use App\Models\Subscription;

use App\Models\Transaction;
use App\User;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CourseReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:courseReminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate reminder for courses';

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
        $today = Carbon::today();
        $complete_status_id = Status::getId('completed');
        $incomplete_status_id = Status::getId('uncompleted');

        $pending = Course_user::whereNotIn('status_id', [$complete_status_id, $incomplete_status_id])
            ->orderBy('id', 'desc')
            ->has('course')
            ->has('duration')
            ->has('company')
            ->has('user')
            ->get();

        Log::info('Pending course users:', ['count' => $pending->count()]);

        if (is_object($pending)) {
            foreach ($pending as $item) {
                $duration = $item->duration;

                if (!$duration || !$duration->start || !$duration->end) {
                    continue;
                }

                $company = $item->company;
                $course = $item->course;
                $user = $item->user;

                $start = Carbon::parse($duration->start)->startOfDay();
                $end = Carbon::parse($duration->end)->startOfDay();

                $halfway = $start->copy()->addDays($start->diffInDays($end) / 2)->startOfDay();
                $threeDaysBeforeEnd = $end->copy()->subDays(3)->startOfDay();
                $dayBeforeEnd = $end->copy()->subDay()->startOfDay();

                $shouldSend = false;
                $daysLeft = $today->diffInDays($end, false) . " day(s)";

                // 📅 Send reminder on Monday
                if ($today->isMonday() && $today->between($start, $end)) {
                    Log::info("Weekly reminder for user {$user->id}");
                    $shouldSend = true;
                }

                // 🔔 3 days before end
                if ($today->equalTo($threeDaysBeforeEnd)) {
                    Log::info("3-day reminder for user {$user->id}");
                    $shouldSend = true;
                }

                // ⏰ 1 day before end
                if ($today->equalTo($dayBeforeEnd)) {
                    Log::info("Final day reminder for user {$user->id}");
                    $shouldSend = true;
                }

                // Check if today is either halfway or 1 day before end
                // if ($today->equalTo($halfway) || $today->equalTo($dayBeforeEnd)) {

                //     $daysLeft = $today->diffInDays($end, false) . " day(s)";


                //     Log::info('TODAY A COURSE REMINDER WAS SENT TO ' .  $user->id . ' HalfWay-' . $halfway . ' DayBeforEnd- ' . $dayBeforeEnd . ' Start day- ' . $start . ' End day- ' . $end . ' daysLeft- ' . $daysLeft . "\n");
                //     $hr = User::where('company_id', $company->id)->where('role_id', Status::getId('hr'))->first();
                //     $hrName = is_object($hr) ? $hr->firstname . ' ' . $hr->lastname : '';

                //     $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                //     if (!empty($company->url)) {
                //         $loginUrl = $company->url . '/login';
                //     }

                //     // Prepare email content
                //     $msg = Emailcontent::getContent('course-reminder');
                //     $msg = str_replace('{{courseName}}', $course->name, $msg);
                //     $msg = str_replace('{{userName}}', $user->firstname . ' ' . $user->lastname, $msg);
                //     $msg = str_replace('{{daysLeft}}', $daysLeft, $msg);
                //     $msg = str_replace('{{login}}', $loginUrl, $msg);
                //     $msg = str_replace('{{hrName}}', $hrName, $msg);
                //     $msg = str_replace('{{companyName}}', $company->name, $msg);

                //     // Send email
                //     $mailer = new Mail();
                //     $mailer->subject = 'Course Reminder';
                //     $mailer->company_id = $company->id;
                //     $mailer->to = $user->email;
                //     $mailer->content = $msg;
                //     $mailer->template = 'company';
                //     $mailer->save();

                //     SendEmail::dispatch($mailer);
                // }

                if ($shouldSend) {
                    $hr = User::where('company_id', $company->id)->where('role_id', Status::getId('hr'))->first();
                    $hrName = is_object($hr) ? $hr->firstname . ' ' . $hr->lastname : '';

                    $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                    if (!empty($company->url)) {
                        $loginUrl = $company->url . '/login';
                    }

                    $msg = Emailcontent::getContent('course-reminder');
                    $msg = str_replace('{{courseName}}', $course->name, $msg);
                    $msg = str_replace('{{userName}}', $user->firstname . ' ' . $user->lastname, $msg);
                    $msg = str_replace('{{daysLeft}}', $daysLeft, $msg);
                    $msg = str_replace('{{login}}', $loginUrl, $msg);
                    $msg = str_replace('{{hrName}}', $hrName, $msg);
                    $msg = str_replace('{{companyName}}', $company->name, $msg);

                    $mailer = new Mail();
                    $mailer->subject = 'Course Reminder';
                    $mailer->company_id = $company->id;
                    $mailer->to = $user->email;
                    $mailer->content = $msg;
                    $mailer->template = 'company';
                    $mailer->save();

                    SendEmail::dispatch($mailer);
                }
            }
        }
    }
    // public function handle()
    // {
    //     //get due loans
    //     $today = date('Y-m-d');
    //     $complete_status_id = Status::getId('completed');
    //     $incomplete_status_id = Status::getId('uncompleted');

    //     $pending = Course_user::whereNotIn('status_id',[$complete_status_id, $incomplete_status_id])
    //         ->orderBy('id', 'desc')
    //         ->has('course')
    //         ->has('duration')
    //         ->has('company')
    //         ->has('user')
    //         ->get();



    //     if(is_object($pending))
    //     {
    //         foreach ($pending as $item)
    //         {
    //             $duration = $item->duration->duration;
    //             $company = $item->company;

    //             $hr = User::where('company_id',$company->id)->where('role_id',Status::getId('hr'))->first();
    //             $hrName = is_object($hr) ? $hr->firstname.' '.$hr->lastname : '';



    //             $start_date = date('Y-m-d', strtotime($item->created_at));
    //             //get number of days between assigned date and today
    //             $daysElapsed = days_between($start_date, $today);

    //             $durationHalfWay = (int) floor($duration/2);
    //             $duration2DaysAway = $duration - $daysElapsed;


    //             $daysLeft = $duration2DaysAway." day(s)";

    //             if(($daysElapsed == $durationHalfWay) || ($duration2DaysAway == 2))
    //             {
    //                 $course = $item->course;
    //                 $user = $item->user;

    //                 $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
    //                if ($company->url != "") {
    //                     $loginUrl = $company->url.'/login';
    //                 }
    //                 //send mail
    //                 $msg = Emailcontent::getContent('course-reminder');
    //                 $msg = str_replace('{{courseName}}', $course->name, $msg);
    //                 $msg = str_replace('{{userName}}', $user->firstname.' '.$user->lastname, $msg);
    //                 $msg = str_replace('{{daysLeft}}', $daysLeft, $msg);
    //                 $msg = str_replace('{{login}}', $loginUrl, $msg);
    //                 $msg = str_replace('{{hrName}}', $hrName, $msg);
    //                 $msg = str_replace('{{companyName}}', $company->name, $msg);

    //                 //send email
    //                 $mailer = new Mail();
    //                 $mailer->subject = 'Course Reminder';
    //                 $mailer->company_id = $company->id;
    //                 $mailer->to = $user->email;
    //                 $mailer->content = $msg;
    //                 $mailer->template = 'company';
    //                 $mailer->save();
    //                 SendEmail::dispatch($mailer);
    //             }




    //         }
    //     }

    // }
}
