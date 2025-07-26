<?php

namespace App\Jobs;

use App\Actions\CourseAssignment;
use App\Import\ExcelImport;
use App\Models\Company;
use App\Models\Course_user;
use App\User;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class AssignStaffToCourseViaEmailUpload implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $unregisteredEmails;

    public function __construct(public $companyId, public $course_id, public $email, public $index)
    {
        $this->unregisteredEmails = [];
    }


    public function handle()
    {
        $company_id = $this->companyId;
        $course_id = $this->course_id;
        $email = $this->email;

        if ($this->batch()->cancelled()) {
            return;
        }

        try {
            $company = Company::find($company_id);
            Log::info("🔥 AssignStaffToCourseViaEmailUpload started", [
                'company' => $company->name,
                'course_id' => $course_id,
                'email' => $email
            ]);

            $user = User::whereIn('email', $email)->first;

            if (!$user) {
                // send ema
                $this->unregisteredEmails[] = $email;

                Log::info("Email to assign $email to a course", [
                    "massage" => "email not registered",
                    'course_id' => $course_id,
                    'company' => $company->name
                ]);
            }

            if ($user) {
                do {
                    $reference = "cus" . $this->course_id . time();
                    $is_exist = Course_user::where('reference', $reference)->first();
                } while (!is_null($is_exist));
                // notify admin/hr on list of not found emails

                $action = new CourseAssignment();
                $action->execute($company, $course_id, $user->id, $this->index, $reference);
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error('AssignStaffToCourseViaEmailUpload failed', [
                'message' => $th->getMessage(),
                'trace' => $th->getTraceAsString(),
            ]);
        }
    }
}
