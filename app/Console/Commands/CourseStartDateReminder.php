<?php

namespace App\Console\Commands;

use App\Jobs\SendAttachment;
use App\Jobs\SendEmail;
use App\Models\Course;
use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\Emailcontent;
use App\Models\Invoice;
use App\Models\Mail;
use App\Models\Plan;
use App\Models\Status;
use App\Models\Subscription;
use Carbon\Carbon;
use App\Models\Transaction;
use App\User;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CourseStartDateReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:courseStartDateReminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate reminder for courses starting on a specific date';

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
        // $today = date('Y-m-d');
        $today = Carbon::today();
        $pending = Course_duration::whereDate('start', '=', $today)->get();


        $course_id_array = array();
        if (is_object($pending)) {
            foreach ($pending as $item) {
                array_push($course_id_array, $item->course_id);
            }
        }


        //get all users taking this courses
        $course_users = Course_user::whereIn('course_id', $course_id_array)
            ->has('course')
            ->has('duration')
            ->has('company')
            ->has('user')->get();


        if (is_object($course_users)) {
            foreach ($course_users as $item) {
                $duration = $item->duration;

                if (!$duration || !$duration->start || !$duration->end) {
                    continue;
                }

                $company = $item->company;
                $course = $item->course;
                $user = $item->user;

                $start = Carbon::parse($duration->start)->startOfDay();
                $end = Carbon::parse($duration->end)->startOfDay();

                $daysLeft = $today->diffInDays($end, false) . " day(s)";
                $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
                if ($company->url != "") {
                    $loginUrl = $company->url . '/login';
                }
                $hr = User::where('company_id', $company->id)->where('role_id', Status::getId('hr'))->first();
                $hrName = is_object($hr) ? $hr->firstname . ' ' . $hr->lastname : '';
                //send mail
                $msg = Emailcontent::getContent('course-reminder');
                $msg = str_replace('{{courseName}}', $course->name, $msg);
                $msg = str_replace('{{userName}}', $user->firstname . ' ' . $user->lastname, $msg);
                $msg = str_replace('{{daysLeft}}', $daysLeft, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);
                $msg = str_replace('{{companyName}}', $company->name, $msg);
                $msg = str_replace('{{hrName}}', $hrName, $msg);

                //send email
                $mailer = new Mail();
                $mailer->subject = 'Course Start Date Reminder';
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
