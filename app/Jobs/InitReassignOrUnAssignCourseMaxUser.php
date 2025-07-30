<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Course_duration;
use App\Models\Course_user;
use Exception;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class InitReassignOrUnAssignCourseMaxUser implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public Company $company, public array $data, public $action, public $hrName)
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
        if ($this->batch()->cancelled()) {
            return;
        }

        try {
            $company = $this->company; // FIXED: no need to query again

            $courseUsers = Course_user::whereIn('id', $this->data['userIds'])
                ->orderBy('created_at', 'desc')
                ->get();

            $startendDate = ['start' => $this->data['start'], "end" => $this->data['end']];
            $jobs = [];

            foreach ($courseUsers as $courseUser) {
                Log::info(json_encode($courseUser));

                if ($this->action === 'unassign') {
                    $jobs[] = new UnassignCourseMaxUser(
                        $courseUser,
                        $company,
                        $this->data['courseId']
                    );
                } else {
                    $jobs[] = new ReassignCourseMaxUser(
                        $courseUser,
                        $company,
                        $startendDate,
                        $this->hrName
                    );
                }
            }

            $this->batch()->add($jobs);
        } catch (\Throwable $th) {
            Log::error("InitReassignOrUnAssignCourseMaxUser failed", [
                "message" => $th->getMessage(),
                "trace" => $th->getTraceAsString(),
            ]);

            throw $th; // Let Laravel retry or log as needed
        }
    }
}
