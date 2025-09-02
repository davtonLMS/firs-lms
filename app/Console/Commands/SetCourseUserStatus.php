<?php

namespace App\Console\Commands;

use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Learning_path_duration;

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
        $now = Carbon::now();

        $completeStatusID = Status::getId('completed');
        $incompleteStatusID = Status::getId('uncompleted');

        $getCourses = Course_user::whereNotIn('status_id', [$completeStatusID, $incompleteStatusID])
            ->orderBy('id', 'desc')
            ->has('company')
            ->has('course')
            ->has('duration')
            ->has('user')
            ->get();


        Log::info("getCourses count: " . $getCourses->count());
        if (is_object($getCourses)) {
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


                // if (is_object($item->duration)) {
                //     $courseEndDate = date("Y-m-d", strtotime($item->duration->end));
                //     $updateToIncomplete = false;
                //     if ($courseEndDate < $today) {
                //         $updateToIncomplete = true;
                //     }

                //     if ($updateToIncomplete == true) {
                //         $item->status_id = $incompleteStatusID;
                //         $item->save();
                //     }
                // }

                $courseEndDateTime = null;

                // ✅ If learning_path_id exists, check learning_path_durations table
                if (!empty($item->learning_path_id)) {
                    $lpDuration = Learning_path_duration::where('learning_path_id', $item->learning_path_id)->first();
                    if ($lpDuration) {
                        $courseEndDateTime = Carbon::parse($lpDuration->end);
                    }
                }
                // ✅ Else fallback to normal course duration
                elseif (is_object($item->duration)) {
                    $courseEndDateTime = Carbon::parse($item->duration->end);
                }

                // Log::info("courseEndDateTime: {$courseEndDateTime}");

                // ✅ Compare using full datetime
                if ($courseEndDateTime && $courseEndDateTime->lt($now)) {
                    $item->status_id = $incompleteStatusID;
                    $item->save();
                    Log::info("Updated Course User ID: {$item->id} to status ID: {$item->status_id}");
                }
            }
        }
    }
}
