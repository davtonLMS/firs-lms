<?php

namespace App\Console\Commands;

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

            // Log::info("checking course user of status != $status");

            Course_user::with('duration')
                ->where('status_id', $notstartedstatusId)
                ->orWhere('status_id', $inprogresstatusId)
                ->orWhere('status_id', Status::getId('not-started'))
                ->chunk(100, function ($courseUsers) use ($now, $uncompletestatusId) {
                    foreach ($courseUsers as $user) {
                        // Log::debug("status before update: " . $user->status_id);
                        $endDate = optional($user->duration)->end;

                        // Log::debug("course duration endate: " . $user->duration->end);


                        if ($endDate && $now->diffInDays($endDate, false) <= 0) {
                            // $user->update(['status_id' => $status]);
                            $user->status_id = $uncompletestatusId;
                            $user->passmark = null;
                            $user->score = null;
                            $user->save();
                            // Log::debug("status after update: {$user->status_id}");
                        }
                    }
                });

            $this->info('Expired course users have been marked as uncompleted.');
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
