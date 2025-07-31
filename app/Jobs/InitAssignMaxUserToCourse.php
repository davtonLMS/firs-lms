<?php

namespace App\Jobs;

use App\Models\Company;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class InitAssignMaxUserToCourse implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public array $excelRow, public Company $company, public string $courseId)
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

        if ($this->batch()?->cancelled()) {
            return;
        }

        try {

            Log::info("InitAssignMaxUserToCourse job started", [
                "courseId" => $this->courseId,
                "row_count" => count($this->excelRow),
            ]);

            $rows = $this->excelRow;

            $rows = $this->excelRow;
            $jobs = collect($rows)->map(function ($row, $index) {
                $email = trim($row[0]);
                if (empty($email)) return null;
                return new AssignStaffToCourseViaEmailUpload($this->company, $this->courseId, $email, $index + 1);
            })->filter()->toArray();

            Log::info("Jobs to be added", ['jobs_count' => count($jobs)]);
            $this->batch()->add($jobs);
            Log::info("Jobs added to batch");
        } catch (\Throwable $th) {

            Log::error("Error: failed to initialize max course assignment via email", [
                "message" => $th->getMessage(),
                "courseId" => $this->courseId,
            ]);
            throw $th;
        }
    }
}
