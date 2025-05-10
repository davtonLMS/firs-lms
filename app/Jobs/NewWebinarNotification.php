<?php

namespace App\Jobs;

use App\Import\ExcelImport;
use App\Models\Company;
use App\Models\Department;
use App\Models\Division;
use App\Models\Email_notification;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subsidiary;
use App\Models\UploadStaff as UploadStaffModel;
use App\Models\Webinar;
use App\Models\Webinar_hr;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class NewWebinarNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $webinarModel;

    public function __construct(Webinar $webinarModel)
    {
        $this->webinarModel = $webinarModel;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $webinar = Webinar::find($this->webinarModel->id);
        $company = Company::find($webinar->company_id);
        $email_notification = Email_notification::getId('assign-webinar');
        $email_notification_id = is_object($email_notification) ? $email_notification->id : '';


        if ($webinar) {

            $period = $webinar->start_time . ' - ' . $webinar->end_time;
            $url = 'https://' . $company->domain . '.' . config('app.domain') . '/login';
            $loginUrl = 'https://' . $company->domain . '.' . config('app.domain') . '/login';


            //map staffs to webinar
            if ($webinar->send_to == 'yes') {
                //get all staffs
                $staff_role_id = Role::getId('staff');
                $staffs = User::where('company_id', $webinar->company_id)
                    ->where('role_id', $staff_role_id)
                    ->get();
            } else {
                $invitedStaffs = explode(',', $webinar->invited_staffs);
                $staffs = User::whereIn('id', $invitedStaffs)
                    ->where('company_id', $webinar->company_id)
                    ->get();
            }


            foreach ($staffs as $staff) {
                $alreadyExists = Webinar_hr::where('webinar_id', $webinar->id)
                    ->where('user_id', $staff->id)
                    ->exists();
                if (!$alreadyExists) {
                    $webinar_hr = new Webinar_hr();
                    $webinar_hr->webinar_id = $webinar->id;
                    $webinar_hr->company_id = $staff->company_id;
                    $webinar_hr->user_id = $staff->id;
                    $webinar_hr->save();

                    $msg = Emailcontent::getContent('webinar-to-staff');
                    $msg = str_replace('{{username}}', $staff->firstname . ' ' . $staff->lastname, $msg);
                    $msg = str_replace('{{name}}', $webinar->name, $msg);
                    $msg = str_replace('{{date}}', $webinar->date, $msg);
                    $msg = str_replace('{{time}}', $period, $msg);
                    $msg = str_replace('{{link}}', $url, $msg);
                    $msg = str_replace('{{login}}', $loginUrl, $msg);


                    $mail = new Mail;
                    $mail->subject = 'New Webinar';
                    $mail->to = $staff->email;
                    $mail->user_id = $staff->id;
                    $mail->company_id = $company->id;
                    $mail->email_notification_id = $email_notification_id;
                    $mail->content = $msg;
                    $mail->save();

                    SendEmail::dispatch($mail);
                }
            }
        }
    }
}
