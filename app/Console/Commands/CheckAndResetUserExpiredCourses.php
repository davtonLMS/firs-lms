<?php

namespace App\Console\Commands;

use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\Status;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckAndResetUserExpiredCourses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'courses:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark course users as uncompleted if the course duration has expired';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $now = Carbon::now();
            $notstartedstatusId = Status::getId('not-started');
            $inprogresstatusId = Status::getId('in-progress');
            $uncompletestatusId = Status::getId('uncompleted');

            //   GEt course durations that have expired
            $expiredDurations = Course_duration::where('end', "<", $now)->pluck("course_id");

            if (!$expiredDurations) {
                Log::info("No expired courses found");
                return;
            }

            // Log::info("Expired courses found: ", $expiredDurations->count());

            // update course_users where course has expired and status
            $updated  = Course_user::whereIn("course_id", $expiredDurations)
                ->where('status_id', $notstartedstatusId)
                ->orWhere("status_id", $inprogresstatusId)
                ->update([
                    'status_id' => $uncompletestatusId,
                    // "passmark" => null,
                    "score" => null
                ]);

            Log::info("Marked $updated course");
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
