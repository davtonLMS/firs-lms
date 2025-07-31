<?php

namespace App\Actions;

use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\CompanyActivityLog;
use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_duration;
use App\Models\Course_user;
use App\Models\CourseAssignHistory;
use App\Models\CourseMode;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Illuminate\Support\Facades\Log;

class CourseAssignment
{

    public function execute(Company $company, User $user, Course $course, $assignedCount, $reference)
    {

        Log::info("data", [$company->id, $course->id, $user->id, $assignedCount, $reference]);


        $courseDuration =  Course_duration::where('company_id', $company->id)
            ->where('course_id', $course->id)
            ->orderBy('id', 'desc')
            ->first();

        // $assignedCount = 0;

        if (!$courseDuration) {
            Log::error("Course duration not found", [
                'company_id' => $company->id,
                'course_id' => $course->id,
            ]);
            throw new \Exception("Course duration not found for course ID {$course->id}");
        }

        $is_exist = Course_user::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('company_id', $company->id)
            ->whereNull('visible')
            ->first();

        // dd($is_exist);
        if (!is_object($is_exist)) {

            $staff = $user;
            $course_user = $this->handleAssignment($company->id, $user->id, $course->id, $reference, $courseDuration->id, $staff->department_id);

            $email_notification = Email_notification::getId('assign-course');
            $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/sf/course';
            if ($company->url != "") {
                $loginUrl = $company->url . '/sf/courses';
            }

            if ($course_user) {

                //send email
                $mail = new Mail;
                $mail->subject = 'Course Assignment';
                $mail->to = $staff->email;
                $mail->user_id = $staff->id;
                $mail->company_id = $company->id;
                $mail->email_notification_id = $email_notification_id;
                $user_name =  $staff->firstname . ' ' . $staff->lastname;

                $daysLeft = days_difference($courseDuration->start, $courseDuration->end);

                $hr = User::where(["company_id" => $company->id, 'role_id' => Role::getId('hr')])->first();
                $hrName = $hr->firstname . ' ' . $hr->lastname;


                $msg = Emailcontent::getContent('add-course');
                $msg = str_replace('{{course}}', $course->name, $msg);
                $msg = str_replace('{{name}}', $user_name, $msg);
                $msg = str_replace('{{login}}', $loginUrl, $msg);
                $msg = str_replace('{{duration}}', $daysLeft, $msg);
                $msg = str_replace('{{hrName}}', $hrName, $msg);
                $msg = str_replace('{{companyName}}', $company->name, $msg);
                $mail->content = $msg;
                $mail->template = 'company';
                $mail->save();

                SendEmail::dispatch($mail);
            }

            // $assignedCount++;

            $course_assign = new CourseAssignHistory();
            $startDate = date('Y-m-d H:i:s', strtotime($courseDuration->start));
            $endDate = date('Y-m-d H:i:s', strtotime($courseDuration->end));
            $course_assign->SaveAssignment($course->id, $company->id, $courseDuration->id, $assignedCount, $startDate, $endDate, 'staff', $reference);

            //add to  company activity log
            $company_log = new CompanyActivityLog();
            $company_log->company_id = $company->id;
            $company_log->action = "Assigned course to multiple staffs";
            $company_log->save();
        }
    }


    protected function handleAssignment($company, $user_id, $course_id, $reference, $course_duration_id, $department_id)
    {
        $course_user = new Course_user();
        $course_user->user_id = $user_id;
        $course_user->course_id = $course_id;
        $course_user->reference = $reference;
        $course_user->assigned_date = date('Y-m-d H:i:s');
        $course_user->status_id = Status::getId('not-started');
        $course_user->company_id = $company;
        $course_user->course_duration_id = $course_duration_id;
        $course_user->course_mode_id = CourseMode::getId('assigned');
        $course_user->course_assignment_type_id = Course_assignment_type::getId('staff');
        $course_user->department_id = $department_id;
        $course_user->save();


        return $course_user;
    }

    protected function handleEmail() {}
}
