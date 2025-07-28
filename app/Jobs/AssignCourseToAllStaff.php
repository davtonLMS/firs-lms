<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Course;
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
use App\Models\Role;
use App\Models\Status;
use App\Models\Transaction;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\PageException;
use Illuminate\Support\Facades\Log;

class AssignCourseToAllStaff implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $course_id;
    protected $company_id;

    public function __construct($course_id, $company_id)
    {
        $this->course_id = $course_id;
        $this->company_id = $company_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    // public function handle()
    // {
    //     $course_id = $this->course_id;
    //     $company_id = $this->company_id;

    //     try {
    //         //code...

    //         $company = Company::find($company_id);

    //         //check if duration has been set for course
    //         $duration = Course_duration::where('company_id', $company_id)
    //             ->where('course_id', $course_id)
    //             ->orderBy('id', 'desc')
    //             ->first();


    //         //get all company staff
    //         $hr = User::where('company_id', $company_id)->where('role_id', Role::getId('hr'))->first();
    //         $staff = User::where('company_id', $company_id)->where('role_id', Role::getId('staff'))->get();

    //         Log::info('Assigning course to all staff for company: ' . $company->name . ' - ' . $staff->count() . ' staff members.');

    //         $course = Course::find($course_id);
    //         $email_notification = Email_notification::getId('assign-course');

    //         $email_notification_id = is_object($email_notification) ? $email_notification->id : '';
    //         $duration_id = is_object($duration) ? $duration->id : '';


    //         $duration = days_between($duration->start, $duration->end);
    //         $daysLeft = $duration . " day(s)";


    //         do {
    //             $reference = "cus" . $course_id . time();
    //             $is_exist = Course_user::where('reference', $reference)->first();
    //         } while (!is_null($is_exist));


    //         $staffCount = 0;
    //         $templateMessage = Emailcontent::getContent('add-course');
    //         // foreach ($staff as $item){
    //         //     //check if user is assigned 
    //         //     $user_id = $item->id;
    //         //     $is_exist = Course_user::where('user_id',$user_id)
    //         //         ->where('course_id',$course->id)
    //         //         ->where('company_id',$company->id)
    //         //         ->first();

    //         //     if(!is_object($is_exist)){ 
    //         //         $course_user = new Course_user();
    //         //         $course_user->user_id = $user_id;
    //         //         $course_user->course_id = $course_id;
    //         //         $course_user->company_id = $company->id;
    //         //         $course_user->reference = $reference;
    //         //         $course_user->status_id = Status::getId('not-started');
    //         //         $course_user->course_duration_id = $duration_id;
    //         //         $course_user->assigned_date = date('Y-m-d H:i:s');
    //         //         $course_user->course_assignment_type_id = Course_assignment_type::getId('all-staff');
    //         //         $course_user->department_id = $item->department_id;
    //         //         $course_user->save();

    //         //         $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';

    //         //         if ($company->url != "") {
    //         //             $loginUrl = $company->url.'/login';
    //         //         }

    //         //         $hrName = $hr->firstname.' '.$hr->lastname;

    //         //         if(is_object($course_user))
    //         //         {
    //         //             //send email
    //         //             $mail = new Mail;
    //         //             $mail->subject = 'Course Assignment';
    //         //             $mail->to = $item->email;
    //         //             $mail->user_id = $item->id;
    //         //             $mail->company_id = $company->id;
    //         //             $mail->email_notification_id = $email_notification_id;
    //         //             $user_name =  $item->firstname.' '.$item->lastname;

    //         //             $msg = $templateMessage;
    //         //             $msg = str_replace('{{course}}', $course->name, $msg);
    //         //             $msg = str_replace('{{name}}', $user_name, $msg);
    //         //             $msg = str_replace('{{login}}', $loginUrl, $msg);
    //         //             $msg = str_replace('{{duration}}', $daysLeft, $msg);
    //         //             $msg = str_replace('{{hrName}}', $hrName, $msg);
    //         //             $msg = str_replace('{{companyName}}', $company->name, $msg);
    //         //             $mail->template = 'company';
    //         //             $mail->content = $msg;
    //         //             $mail->save();

    //         //             // SendEmail::dispatch($mail);
    //         //         }
    //         //     }
    //         //     $staffCount++;
    //         // }

    //         $staffQuery = User::where('company_id', $company_id)
    //             ->where('role_id', Role::getId('staff'));

    //         $staffCount = 0;

    //         $staffQuery->chunk(100, function ($staffChunk) use (
    //             $company,
    //             $course,
    //             $course_id,
    //             $company_id,
    //             $email_notification_id,
    //             $duration_id,
    //             $daysLeft,
    //             $reference,
    //             $templateMessage,
    //             $hr,
    //             &$staffCount
    //         ) {
    //             foreach ($staffChunk as $item) {
    //                 $user_id = $item->id;
    //                 $is_exist = Course_user::where('user_id', $user_id)
    //                     ->where('course_id', $course->id)
    //                     ->where('company_id', $company->id)
    //                     ->first();

    //                 if (!is_object($is_exist)) {
    //                     $course_user = new Course_user();
    //                     $course_user->user_id = $user_id;
    //                     $course_user->course_id = $course_id;
    //                     $course_user->company_id = $company->id;
    //                     $course_user->reference = $reference;
    //                     $course_user->status_id = Status::getId('not-started');
    //                     $course_user->course_duration_id = $duration_id;
    //                     $course_user->assigned_date = date('Y-m-d H:i:s');
    //                     $course_user->course_assignment_type_id = Course_assignment_type::getId('all-staff');
    //                     $course_user->department_id = $item->department_id;
    //                     $course_user->save();

    //                     $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
    //                     if ($company->url != "") {
    //                         $loginUrl = $company->url . '/login';
    //                     }

    //                     $hrName = $hr->firstname . ' ' . $hr->lastname;
    //                     $user_name = $item->firstname . ' ' . $item->lastname;

    //                     if (is_object($course_user)) {
    //                         $msg = str_replace(
    //                             ['{{course}}', '{{name}}', '{{login}}', '{{duration}}', '{{hrName}}', '{{companyName}}'],
    //                             [$course->name, $user_name, $loginUrl, $daysLeft, $hrName, $company->name],
    //                             $templateMessage
    //                         );

    //                         $mail = new Mail();
    //                         $mail->subject = 'Course Assignment';
    //                         $mail->to = $item->email;
    //                         $mail->user_id = $item->id;
    //                         $mail->company_id = $company->id;
    //                         $mail->email_notification_id = $email_notification_id;
    //                         $mail->template = 'company';
    //                         $mail->content = $msg;
    //                         $mail->save();

    //                         SendEmail::dispatch($mail);
    //                     }
    //                 }

    //                 $staffCount++;
    //             }
    //         });


    //         $duration = Course_duration::where('company_id', $company_id)
    //             ->where('course_id', $course_id)
    //             ->orderBy('id', 'desc')
    //             ->first();

    //         $course_assign = new CourseAssignHistory();
    //         $startDate = date('Y-m-d H:i:s', strtotime($duration->start));
    //         $endDate = date('Y-m-d H:i:s', strtotime($duration->end));
    //         $course_assign->SaveAssignment($course_id, $company_id, $duration->id, $staffCount, $startDate, $endDate, 'All Staff', $reference);
    //     } catch (\Exception $e) {
    //         throw new PageException($e);
    //     }
    // }


    public function handle()
    {
        try {
            $course_id = $this->course_id;
        $company_id = $this->company_id;
            $company = Company::findOrFail($this->company_id);
            $course = Course::findOrFail($this->course_id);
            $hr = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('hr'))->first();

            $duration = Course_duration::where('company_id', $company->id)
                ->where('course_id', $course->id)
                ->latest()->first();

            $email_notification = Email_notification::getId('assign-course');
            $templateMessage = Emailcontent::getContent('add-course');

            $reference = 'cus' . $course->id . time();
            $daysLeft = days_between($duration->start, $duration->end) . ' day(s)';
            $duration_id = $duration->id ?? null;
            $email_notification_id = $email_notification->id ?? null;
            $hrName = $hr->firstname . ' ' . $hr->lastname;

            $staffQuery = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->select('id');

            $chunkIndex = 0;

            $staffQuery->chunk(100, function ($chunk) use (
                $reference,
                $templateMessage,
                $daysLeft,
                $duration_id,
                $email_notification_id,
                $hrName,
                $company,
                $course,
                &$chunkIndex
            ) {
                $userIds = $chunk->pluck('id')->toArray();

                AssignCourseToAllStaffChunk::dispatch(
                    $userIds,
                    $course->id,
                    $company->id,
                    $reference,
                    $templateMessage,
                    $daysLeft,
                    $email_notification_id,
                    $duration_id,
                    $hrName,
                    $company->url,
                    $company->domain,
                    $company->name,
                    $chunkIndex++
                );
            });

            Log::info("AssignCourseToAllStaff: Dispatched chunked jobs for course_id {$course->id}, company_id {$company->id}");

            $duration = Course_duration::where('company_id', $company_id)
                ->where('course_id', $course_id)
                ->orderBy('id', 'desc')
                ->first();

                $staffCount = User::where('company_id', $company->id)
                ->where('role_id', Role::getId('staff'))
                ->count();

            $course_assign = new CourseAssignHistory();
            $startDate = date('Y-m-d H:i:s', strtotime($duration->start));
            $endDate = date('Y-m-d H:i:s', strtotime($duration->end));
            $course_assign->SaveAssignment($course_id, $company_id, $duration->id, $staffCount, $startDate, $endDate, 'All Staff', $reference);
        } catch (\Exception $e) {
            throw new PageException($e);
        }
    }
}
