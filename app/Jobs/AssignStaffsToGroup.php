<?php

namespace App\Jobs;

use App\Models\Course_assignment_type;
use App\Models\Course_duration;
use App\Models\Course_subsidiary;
use App\Models\Course_user;
use App\Models\CourseMode;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Group_staff_job;
use App\Models\Mail;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AssignStaffsToGroup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $groupStaffJob;

    public function __construct(Group_staff_job $groupStaffJob)
    {
        $this->groupStaffJob = $groupStaffJob;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        $user_array = explode(',', $this->groupStaffJob->users);

        $emailNotificationMessage = Emailcontent::getContent('add-group');
        $email_notification = Email_notification::getId('add-group');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';

        $group_id = $this->groupStaffJob->group_id;
        $group = Group::find($this->groupStaffJob->group_id);
        $company_id = $this->groupStaffJob->company_id;

        foreach ($user_array as $user_id){
            $staff = User::find($user_id);
            $is_exist = Group_staff::where('group_id',$group_id)->where('user_id',$user_id)->first();

            if(!is_object($is_exist))
            {
                $groupStaff = new Group_staff();
                $groupStaff->group_id = $group_id;
                $groupStaff->user_id = $user_id;
                $groupStaff->save();

                if($groupStaff){

                    //send email
                    $mail = new Mail;
                    $mail->subject = 'Learning Group';
                    $mail->to = $staff->email;
                    $mail->company_id = $company_id;
                    $mail->user_id = $staff->email;
                    $mail->email_notification_id = $email_notification_id;
                    $user_name =  $staff->firstname.' '.$staff->lastname;


                    $msg = $emailNotificationMessage;
                    $msg = str_replace('{{group}}', $group->name, $msg);
                    $msg = str_replace('{{name}}', $user_name, $msg);
                    $mail->content = $msg;
                    $mail->save();

                    // Log::info('Email learning group dispatched to: '.$staff->email); 
                    SendEmail::dispatch($mail);
                }
            }
        }

    }
}
