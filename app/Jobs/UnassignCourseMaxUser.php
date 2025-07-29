<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\Status;
use Error;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UnassignCourseMaxUser implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Course_user $courseUser, protected Company $company, protected $courseId)

    {
        //
    }

    public function handle()
    {
        try {

            $duration = Course_duration::where('company_id', $this->company->id)
                ->where('course_id', $this->courseUser->course_id)
                ->orderBy('id', 'desc')
                ->first();

            if (!$duration) {
                throw new Error("Course duration not found", 404);
            }

            $this->courseUser->status_id = Status::getId('uncompleted');
            $this->courseUser->save();
        } catch (\Throwable $th) {
            Log::error("Unable to unassign {$this->courseUser->firstname}", [
                'message' => $th->getMessage(),
                'course' => json_encode($this->courseUser->course),
                "trace" => $th->getTraceAsString()
            ]);
        }
    }
}
