<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\CompanyActivityLog;
use App\Models\Course_assignment_type;
use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\CourseAssignHistory;
use App\Models\CourseMode;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Status;
use Exception;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ReassignCourseMaxUser implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Course_user $courseUser, protected Company $company, protected array $startEndDate, protected string $hrName)
    {
        //
    }


    public function handle()
    {


        try {

            $startDateTimestamp = strtotime($this->startEndDate['start']);
            $startDateFormat = date('Y-m-d H:i:s', $startDateTimestamp);

            $endDateTimestamp = strtotime($this->startEndDate['end']);
            $endDateFormat = date('Y-m-d H:i:s', $endDateTimestamp);

            $courseDuration = new Course_duration();

            $courseDuration->company_id = $this->company->id;
            $courseDuration->course_id = $this->courseUser->course_id;
            $courseDuration->start = $startDateFormat;
            $courseDuration->end = $endDateFormat;
            $courseDuration->save();

            do {
                $reference = "cus" . $this->courseUser->course_id . time();
                $is_exist = Course_user::where('reference', $reference)->first();
            } while (!is_null($is_exist));


            $this->courseUser->reference = $reference;
            $this->courseUser->status_id = Status::getId('not-started');
            $this->courseUser->course_mode_id = CourseMode::getId('assigned');
            $this->courseUser->course_duration_id = $courseDuration->id;
            $this->courseUser->course_assignment_type_id = Course_assignment_type::getId('staff');
            $this->courseUser->score = null;
            // $this->courseUser->passmark = null;
            $this->courseUser->progress_bar = null;
            $this->courseUser->save();

            $course_assign = new CourseAssignHistory();
            $startDate = date('Y-m-d H:i:s', strtotime($courseDuration->start));
            $endDate = date('Y-m-d H:i:s', strtotime($courseDuration->end));
            $course_assign->SaveAssignment($this->courseUser->course_id, $this->courseUser->company_id, $courseDuration->id, 1, $startDate, $endDate, 'Re-Assign Staff', $reference);

            $staff = $this->courseUser->user;
            $course = $this->courseUser->course;

            $this->sendEmail($staff, $course, $courseDuration);
        } catch (\Exception $error) {
            Log::info(
                "Reassign or un-assign error",
                ['message' => $error->getMessage(), 'trace' => $error->getTrace()]
            );
            throw new Exception("Reassign or un-assign error");
        }
    }


    protected function sendEmail($staff, $course, $courseDuration)
    {
        $email_notification = Email_notification::getId('assign-course');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


        //send email
        $mail = new Mail;
        $mail->subject = 'Course Re-Assignment';
        $mail->to = $staff->email;
        $mail->user_id = $staff->id;
        $mail->company_id = $this->company->id;
        $mail->email_notification_id = $email_notification_id;
        $user_name =  $staff->firstname . ' ' . $staff->lastname;

        $loginUrl = 'https://' . $this->company->domain . '.' . config('app.domain') . '/login';
        if ($this->company->url != "") {
            $loginUrl = $this->company->url . '/login';
        }

        $duration = days_between($courseDuration->start, $courseDuration->end);
        $daysLeft =  $duration . " day(s)";

        $msg = Emailcontent::getContent('add-course');
        $msg = str_replace('{{course}}', $course->name, $msg);
        $msg = str_replace('{{name}}', $user_name, $msg);
        $msg = str_replace('{{login}}', $loginUrl, $msg);
        $msg = str_replace('{{duration}}', $daysLeft, $msg);
        $msg = str_replace('{{hrName}}', $this->hrName, $msg);
        $msg = str_replace('{{companyName}}', $this->company->name, $msg);
        $mail->template = 'company';
        $mail->content = $msg;
        $mail->save();

        SendEmail::dispatch($mail);

        //add to  company activity log
        $company_log = new CompanyActivityLog();
        $company_log->company_id = $this->company->id;
        $company_log->action = "Assigned course to multiple staffs";
        $company_log->save();
    }
}
