<?php

namespace App\Jobs;

use App\Actions\CourseAssignment;
use App\Exceptions\PageException;
use App\Models\Company;
use App\Models\Course_user;
use App\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AssignStaffToCourseViaEmailUpload implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $companyId,
        public string $courseId,
        public string $email,
        public int $index
    ) {}

    public function handle(): void
    {
        if ($this->batch()?->cancelled()) {
            return;
        }

        // Log::warning('email encountered', [
        //     'email' => $this->email,
        //     'course_id' => $this->courseId
        // ]);

        try {
            $company = Company::findOrFail($this->companyId);
            $user = User::where('email', $this->email)->first();

            if (!$user) {
                Log::warning('Unregistered email encountered', [
                    'email' => $this->email,
                    'course_id' => $this->courseId,
                    'company' => $company->name
                ]);
                $key = "missing_emails_batch_" . $this->batchId;
                Cache::push($key, $this->email);
                return;
            }

            $reference = $this->generateUniqueReference();

            $action = new CourseAssignment();

            $action->execute(
                $company,
                $this->courseId,
                $user->id,
                $this->index,
                $reference
            );

            Log::info('User assigned successfully', [
                'email' => $this->email,
                'reference' => $reference
            ]);
        } catch (\Throwable $th) {
            Log::error('Failed to assign staff to course', [
                'message' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);

            throw new PageException($th);
        }
    }

    protected function generateUniqueReference(): string
    {
        do {
            $reference = 'cus' . $this->courseId . now()->timestamp;
        } while (Course_user::where('reference', $reference)->exists());

        return $reference;
    }
}
