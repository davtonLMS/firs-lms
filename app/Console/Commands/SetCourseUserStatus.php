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

class SetCourseUserStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:setCourseUserStatus';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set Course User Status';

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
        $today = date('Y-m-d');

        $complete = Status::getId('completed');

        $getCourses = Course_user::where('status_id','!=',$complete)
            ->orderBy('id', 'desc')
            ->has('company')
            ->has('course')
            ->has('duration')
            ->has('user')
            ->get();

        if(is_object($getCourses)){
            foreach ($getCourses as $item)
            {
                $start_date = date('Y-m-d', $item->created_at);
                //get number of days between assigned date and today
                $daysElapsed = days_between($start_date, $today);

                if(is_object($item->duration))
                {
                    if($daysElapsed >= $item->duration->duration)
                    {
                        $item->status_id = Status::getId('uncompleted');
                        $item->save();
                    }
                }

            }
        }
    }
}
