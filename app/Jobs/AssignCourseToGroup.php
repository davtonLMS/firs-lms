<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Course_assignment_type;
use App\Models\Course_department;
use App\Models\Course_duration;
use App\Models\Course_group;
use App\Models\Course_user;
use App\Models\CourseAssignHistory;
use App\Models\CourseMode;
use App\Models\Department;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Group_staff;
use App\Models\Mail;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AssignCourseToGroup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $course_group;

    public function __construct(Course_group $course_group)
    {
        $this->course_group = $course_group;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $course_group = $this->course_group;
        //get users
        $group_staffs = Group_staff::where('group_id', $course_group->group_id)->has('user')->get();
        $company = Company::find($course_group->company_id);

        $status_id = Status::getId('not-started');
        $mode_id = CourseMode::getId('assigned');
        $assignment_type_id = Course_assignment_type::getId('staff');

        $email_notification = Email_notification::getId('assign-course');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


        $courseDuration = Course_duration::where('course_id', $course_group->course_id)->orderBy('id', 'desc')->first();
        $duration = days_between($courseDuration->start, $courseDuration->end);
        $daysLeft = $duration . " day(s)";
        $rawMsg = Emailcontent::getContent('add-course');

        do {
            $reference = "cus" . $course_group->course_id . time();
            $is_exist = Course_user::where('reference', $reference)->first();
        } while (!is_null($is_exist));

        //assign courses to user
        $staffCount = 0;

        foreach ($group_staffs as $groupStaff) {

            $is_exist = Course_user::where('user_id', $groupStaff->user_id)
                ->where('course_id', $course_group->course_id)
                ->where('company_id', $company->id)
                // ->whereNull('visible')
                ->first();

            if (is_object($is_exist)) {

                continue;
            }

            $course_user = new Course_user();
            $course_user->company_id = $course_group->company_id;
            $course_user->assigned_date = date('Y-m-d');
            $course_user->course_id = $course_group->course_id;
            $course_user->reference = $reference;
            $course_user->status_id = $status_id;
            $course_user->course_mode_id = $mode_id;
            $course_user->course_duration_id = $courseDuration->id;
            $course_user->course_assignment_type_id = $assignment_type_id;
            $course_user->user_id = $groupStaff->user_id;
            $course_user->save();

            // Log::info('Got here', ['course_user', $course_user]);
            //send email
            $mail = new Mail;
            $mail->subject = 'Learning Group Course Assignment';
            $mail->to = $groupStaff->user->email;
            $mail->company_id = $course_group->company_id;
            $mail->user_id = $groupStaff->user_id;
            $mail->email_notification_id = $email_notification_id;

            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
            if ($company->url != "") {
                $loginUrl = $company->url . '/login';
            }


            $msg = $rawMsg;
            $msg = str_replace('{{course}}', $course_group->course->name, $msg);
            $msg = str_replace('{{name}}', $groupStaff->user->firstname . ' ' . $groupStaff->user->lastname, $msg);
            $msg = str_replace('{{login}}', $loginUrl, $msg);
            $msg = str_replace('{{duration}}', $daysLeft, $msg);
            $msg = str_replace('{{companyName}}', $company->name, $msg);

            $mail->template = 'company';
            $mail->content = $msg;
            $mail->save();

            SendEmail::dispatch($mail);
            $staffCount++;
        }

        $course_assign = new CourseAssignHistory();
        $startDate = date('Y-m-d H:i:s', strtotime($courseDuration->start));
        $endDate = date('Y-m-d H:i:s', strtotime($courseDuration->end));
        $course_assign->SaveAssignment($course_group->course_id, $course_group->company_id, $courseDuration->id, $staffCount, $startDate, $endDate, 'group', $reference);
    }
}
