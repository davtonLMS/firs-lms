<?php

namespace App\Console\Commands;

use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\Status;

use Illuminate\Console\Command;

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

        $completeStatusID = Status::getId('completed');
        $incompleteStatusID = Status::getId('uncompleted');

        $getCourses = Course_user::whereNotIn('status_id',[$completeStatusID,$incompleteStatusID])
            ->orderBy('id', 'desc')
            ->has('company')
            ->has('course')
            ->has('duration')
            ->has('user')
            ->get();



        if(is_object($getCourses)){
            foreach ($getCourses as $item) {
//                $start_date = date('Y-m-d', strtotime($item->created_at));
//                //get number of days between assigned date and today
//                $daysElapsed = days_between($start_date, $today);
//
//                if(is_object($item->duration))
//                {
//                    if($daysElapsed >= $item->duration->duration)
//                    {
//                        $item->status_id = Status::getId('uncompleted');
//                        $item->save();
//                    }
//                }


                //get course duration
//                $courseDuration = Course_duration::where('course_id', $item->course_id)->latest()->first();
//                $courseStartDate = date("Y-m-d", strtotime($courseDuration->start));


                if (is_object($item->duration))
                {
                    $courseEndDate = date("Y-m-d", strtotime($item->duration->end));
                    $updateToIncomplete = false;
                    if($courseEndDate < $today){
                        $updateToIncomplete = true;
                    }

                    if($updateToIncomplete == true){
                        $item->status_id = $incompleteStatusID;
                        $item->save();
                    }
                }





            }
        }
    }
}
