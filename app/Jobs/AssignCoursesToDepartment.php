<?php

namespace App\Jobs;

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
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class AssignCoursesToDepartment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $course_department;

    public function __construct(Course_department $course_department)
    {
        $this->course_department = $course_department;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $course_department = $this->course_department;
        //get users
        $users = User::where('department_id',$course_department->department_id)->get();

        $status_id = Status::getId('not-started');
        $mode_id = CourseMode::getId('assigned');
        $assignment_type_id = Course_assignment_type::getId('staff');

        $email_notification = Email_notification::getId('assign-course');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

        //newly added
        $hr = User::where('company_id',$course_department->company_id)->where('role_id',Role::getId('hr'))->first();
        $hrName = $hr->firstname.' '.$hr->lastname;


        $courseDuration = Course_duration::where('course_id',$course_department->course_id)->orderBy('id','desc')->first();
        $duration = days_between($courseDuration->start, $courseDuration->end);
        $daysLeft =  $duration. " day(s)";


        $rawMsg = Emailcontent::getContent('add-course');

        //assign courses to user
        $staffCount=0;

        do {
            $reference = "cus".$course_department->course_id.time();
            $is_exist = Course_user::where('reference', $reference)->first();
        } while(!is_null($is_exist));


        foreach ($users as $user)
        {
            $course_user = new Course_user();
            $course_user->company_id = $course_department->company_id;
            $course_user->reference = $reference;
            $course_user->department_id = $course_department->department_id;
            $course_user->assigned_date = date('Y-m-d');
            $course_user->course_id = $course_department->course_id;
            $course_user->course_duration_id = $courseDuration->id;
            $course_user->status_id = $status_id;
            $course_user->course_mode_id = $mode_id;
            $course_user->course_assignment_type_id = $assignment_type_id;
            $course_user->user_id = $user->id;
            $course_user->save();


            //send email
            $mail = new Mail;
            $mail->subject = 'Course Department Assignment';
            $mail->to = $user->email;
            $mail->company_id = $course_department->company->id;
            $mail->user_id = $user->id;
            $mail->email_notification_id = $email_notification_id;

            $loginUrl = 'https://' . $course_department->company->domain . '.' . config('app.domain') . '/login';
            if ($course_department->company->domain == "providusacademy") {
                $loginUrl = 'https://lms.providusbank.com/login';
            }


            $msg = $rawMsg;
            $msg = str_replace('{{course}}', $course_department->course->name, $msg);
            $msg = str_replace('{{name}}', $user->firstname.' '.$user->lastname, $msg);
            $msg = str_replace('{{login}}', $loginUrl, $msg);
            $msg = str_replace('{{duration}}', $daysLeft, $msg);
            $msg = str_replace('{{hrName}}', $hrName, $msg);
            $msg = str_replace('{{companyName}}', $course_department->company->name, $msg);

            $mail->template = 'company';
            $mail->content = $msg;
            $mail->save();

            SendEmail::dispatch($mail);
            $staffCount++;
        }

        $course_assign = new CourseAssignHistory();
        $startDate = date('Y-m-d H:i:s',strtotime($courseDuration->start));
        $endDate = date('Y-m-d H:i:s',strtotime($courseDuration->end));
        $course_assign->SaveAssignment($course_department->course_id,$course_department->company_id,$courseDuration->id,$staffCount,$startDate,$endDate,'department',$reference);

    }
}
