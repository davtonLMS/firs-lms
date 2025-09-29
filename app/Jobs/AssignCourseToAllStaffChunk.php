<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\User;
use App\Models\Course_user;
use App\Models\Status;
use App\Models\Course_assignment_type;
use App\Models\Mail;
class AssignCourseToAllStaffChunk implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $userIds, $course_id, $company_id, $reference, $templateMessage, $daysLeft;
    protected $email_notification_id, $duration_id, $hrName, $companyUrl, $companyDomain, $companyName, $chunkIndex;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        array $userIds,
        $course_id,
        $company_id,
        $reference,
        $templateMessage,
        $daysLeft,
        $email_notification_id,
        $duration_id,
        $hrName,
        $companyUrl,
        $companyDomain,
        $companyName,
        $chunkIndex
    ) {
        $this->userIds = $userIds;
        $this->course_id = $course_id;
        $this->company_id = $company_id;
        $this->reference = $reference;
        $this->templateMessage = $templateMessage;
        $this->daysLeft = $daysLeft;
        $this->email_notification_id = $email_notification_id;
        $this->duration_id = $duration_id;
        $this->hrName = $hrName;
        $this->companyUrl = $companyUrl;
        $this->companyDomain = $companyDomain;
        $this->companyName = $companyName;
        $this->chunkIndex = $chunkIndex;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $users = User::whereIn('id', $this->userIds)->get();

        foreach ($users as $item) {
            $exists = Course_user::where('user_id', $item->id)
                ->where('course_id', $this->course_id)
                ->where('company_id', $this->company_id)
                ->exists();

            if (!$exists) {
                $course_user = new Course_user();
                $course_user->user_id = $item->id;
                $course_user->course_id = $this->course_id;
                $course_user->company_id = $this->company_id;
                $course_user->reference = $this->reference;
                $course_user->status_id = Status::getId('not-started');
                $course_user->course_duration_id = $this->duration_id;
                $course_user->assigned_date = now();
                $course_user->course_assignment_type_id = Course_assignment_type::getId('all-staff');
                $course_user->department_id = $item->department_id;
                $course_user->save();

                $loginUrl = $this->companyUrl ?: ('https://' . $this->companyDomain . '.' . config('app.domain') . '/login');
                $user_name = $item->firstname . ' ' . $item->lastname;

                $msg = str_replace(
                    ['{{course}}', '{{name}}', '{{login}}', '{{duration}}', '{{hrName}}', '{{companyName}}'],
                    [$this->course_id->name, $user_name, $loginUrl, $this->daysLeft, $this->hrName, $this->companyName],
                    $this->templateMessage 
                );

                $mail = new Mail();
                $mail->subject = 'Course Assignment';
                $mail->to = $item->email;
                $mail->user_id = $item->id;
                $mail->company_id = $this->company_id;
                $mail->email_notification_id = $this->email_notification_id;
                $mail->template = 'company';
                $mail->content = $msg;
                $mail->save();

                SendEmail::dispatch($mail);
            }
        }
    }
}
