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
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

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
    protected $description = 'Generate reminder for courses yet to start';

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
//        $unpaid_status_id = Status::getId('unpaid');

        $pending = Course_user::where(DB::raw("DATEDIFF(created_at,'".$today."')"),'<=','7')
            ->orderBy('id', 'desc')
            ->has('course')
            ->with('course')
            ->has('user')
            ->with('user')
            ->whereNull('start_date')
            ->get();


        if(!is_null($pending))
        {
            foreach ($pending as $item)
            {

                $course = $item->course;
                $user = $item->user;

                //send mail
                $msg = Emailcontent::getContent('course-reminder');
                $msg = str_replace('{{courseName}}', $course->name, $msg);
                $msg = str_replace('{{userName}}', $user->firstname.' '.$user->lastname, $msg);
                $msg = str_replace('{{dateAssigned}}', date('Y-m-d',strtotime($item->created_at)), $msg);

                //send email
                $mailer = new Mail();
                $mailer->subject = 'Course Reminder';
                $mailer->to = $user->email;
                $mailer->content = $msg;
                $mailer->save();

//                dd($msg);
                SendAttachment::dispatch($mailer);

            }
        }

    }
}
