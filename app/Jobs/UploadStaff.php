<?php

namespace App\Jobs;

use App\Import\ExcelImport;
use App\Models\Department;
use App\Models\Division;
use App\Models\Emailcontent;
use App\Models\Gender;
use App\Models\Mail;
use App\Models\Role;
use App\Models\Status;
use App\Models\Subscription;
use App\Models\Subsidiary;
use App\Models\UploadStaff as UploadStaffModel;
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
use Illuminate\Support\Facades\Log;

class UploadStaff implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $uploadModel;

    public function __construct(UploadStaffModel $uploadModel)
    {
        $this->uploadModel = $uploadModel;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //        if($request->hasFile('excel')){

        $uploadStaff = UploadStaffModel::where('id', $this->uploadModel->id)->has('company')->first();

        $rows = Excel::toArray(new ExcelImport(), $uploadStaff->path);

        $url = $uploadStaff->url;

        $company_id = $uploadStaff->company_id;


        [$isExpired, $message, $staff_count, $plan_limit] = $this->checkSubscriptionPlanMaxStaff($company_id);




        $gender_male = Gender::where('name', 'Male')->first();
        $gender_female = Gender::where('name', 'Female')->first();

        $staff_role_id = Role::getId('staff');
        $active_status_id = Status::getId('active');
        $today = date('Y-m-d');
        $mail_template = Emailcontent::getContent('welcome-staff');

        if (is_array($rows[0])) {
            $i = 0;
            $m = 0;

            $notifiedHR = false;

            foreach ($rows[0] as $item) {

                if ($isExpired && isset($message) && !$notifiedHR) {

                    Log::error("Account Limit Reached", ['expired' => $isExpired, 'message' => $message]);

                    $hrUser = User::where(['company_id' => $company_id, 'role' => 3])->first();


                    // Send email
                    $subject = "Account Limit Reached — Staff Capacity Exceeded";
                    $msg = Emailcontent::getContent('plan-user-limit-reached');
                    $msg = str_replace('{{name}}', $hrUser->first_name, $msg);
                    $msg = str_replace('{{plan_limit}}', $plan_limit, $msg);
                    $msg = str_replace('{{staff_count}}', $staff_count, $msg);
                    $msg = str_replace('{{support_email}}', 'info@davtonlms.com', $msg);

                    $data = [
                        'company_id' => $company_id,
                        'content' => $msg
                    ];

                    $this->dispatchEmail($subject, $hrUser->email, $data);
                    $notifiedHR = true;
                    break;
                }

                # code...
                if ($i > 0) {

                    $firstname = isset($item[0]) ? $item[0] : '';
                    $lastname = isset($item[1]) ? $item[1] : '';
                    $email   = isset($item[2]) ? $item[2] : '';
                    $staff_id = isset($item[3]) ? $item[3] : '';
                    $staff_phone = isset($item[4]) ? $item[4] : uniqid() . time();
                    $staff_level = isset($item[5]) ? $item[5] : '';
                    $gender_name = isset($item[6]) ? $item[6] : '';
                    $departmentName = isset($item[7]) ? $item[7] : '';
                    $divisionName = isset($item[8]) ? $item[8] : '';
                    $subsidiaryName = isset($item[9]) ? $item[9] : '';

                    $departmentSlug = Str::slug($departmentName);

                    if (isset($firstname) && isset($lastname) && isset($email)) {

                        //check if department exist
                        if ($departmentName != '') {
                            $department = Department::where('slug', $departmentSlug)->where('company_id', $company_id)->first();
                        }


                        if ($subsidiaryName != "") {
                            $subsidiarySlug = Str::slug($subsidiaryName);
                            $subsidiary = Subsidiary::where('slug', $subsidiarySlug)->where('company_id', $company_id)->first();

                            if (!is_object($subsidiary)) {
                                $subsidiary = new Subsidiary();
                                $subsidiary->company_id = $company_id;
                                $subsidiary->name = $subsidiaryName;
                                $subsidiary->slug = $subsidiarySlug;
                                $subsidiary->save();
                            }
                        }

                        if ($divisionName != "") {
                            $divisionSlug = Str::slug($divisionName);
                            $division = Division::where('slug', $divisionSlug)->where('company_id', $company_id)->first();

                            if (!is_object($division)) {
                                $division = new Division();
                                $division->company_id = $company_id;
                                $division->name = $divisionName;
                                $division->slug = $divisionSlug;
                                $division->save();
                            }
                        }

                        if (!is_object($department)) {
                            //department does not exist, create a new one
                            $department = new Department();
                            $department->company_id = $company_id;
                            $department->name = $departmentName;
                            $department->slug = $departmentSlug;
                            $department->save();
                        }




                        $gender_id = (strtolower($gender_name) == 'male') ? $gender_male->id : $gender_female->id;

                        //check if email exists in database
                        //                        $user_exist = User::where('email',$email)->orWhere('phone',$staff_phone)->first();
                        $user_exist = User::where('email', $email)->first();




                        if (is_object($user_exist)) {
                            $user = $user_exist;
                        } else {
                            //check if phone exists in database
                            $password = uniqid();
                            $user = new User();
                            $user->company_id = $company_id;
                            $user->subsidiary_id = $subsidiary->id ?? 0;
                            $user->division_id = $division->id ?? 0;
                            $user->department_id = $department->id ?? 0;
                            $user->staffid = $staff_id;
                            $user->stafflevel = $staff_level;
                            $user->firstname = $firstname;
                            $user->lastname = $lastname;
                            $user->email = $email;
                            $user->gender_id = $gender_id;
                            $user->phone = $staff_phone;
                            $user->role_id = $staff_role_id;
                            $user->email_verified_at = $today;
                            $user->status_id = $active_status_id;
                            $user->password = Hash::make($password);
                            $user->save();


                            //send email
                            $subject = 'Welcome to ' . getConfig('app.name');

                            // $mail = new Mail;
                            // $mail->subject = 'Welcome to ' . getConfig('app.name');
                            // $mail->to = $email;
                            // $mail->company_id = $company_id;
                            $user_name =  $user->firstname . ' ' . $user->lastname;
                            $loginUrl = $url . '/login';


                            $msg = $mail_template;
                            $msg = str_replace('{{name}}', $user_name, $msg);
                            $msg = str_replace('{{url}}', $url, $msg);
                            $msg = str_replace('{{company}}', $uploadStaff->company->name, $msg);
                            $msg = str_replace('{{email}}', $email, $msg);
                            $msg = str_replace('{{login}}', $loginUrl, $msg);
                            if (is_object($user_exist)) {
                                $msg = str_replace('{{password}}', "Use your existing password", $msg);
                            } else {
                                $msg = str_replace('{{password}}', $password, $msg);
                            }

                            $data = [
                                'company_id' => $company_id,
                                'content' => $msg,

                            ];
                            // $mail->content = $msg;
                            // $mail->save();

                            // SendEmail::dispatch($mail);

                            $m++;
                        }
                    }
                }
                $i++;
            }
        }
    }

    protected function checkSubscriptionPlanMaxStaff($companyId)
    {

        $message = '';
        $isExpired = false;

        $totalStaff = User::where(["company_id" => $companyId, "role_id" => 5])->count();

        $subscription = Subscription::with('plan')->where("company_id", $companyId)->latest('created_at')->first();

        if (!$subscription || !$subscription->plan) {
            $message =  "No active subscription plan found.";
            $isExpired = true;
        }

        $plan = $subscription->plan;
        $maxStaff = (int)$plan->max_staff;

        if ($maxStaff > 0 && $totalStaff >= $maxStaff) {
            $message = "You have reached the maximum number of staff allowed on your current plan.";
            $isExpired = true;
        }

        return [$isExpired, $message];
    }


    protected function dispatchEmail($subject, $to, $data)
    {
        $mail = new Mail;
        $mail->subject = $subject;
        $mail->to = $to;
        $mail->company_id = $data['company_id'];

        // $user_name =  $user->firstname . ' ' . $user->lastname;
        // $loginUrl = $url . '/login';


        // $msg = $mail_template;
        // $msg = str_replace('{{name}}', $user_name, $msg);
        // $msg = str_replace('{{url}}', $url, $msg);
        // $msg = str_replace('{{company}}', $uploadStaff->company->name, $msg);
        // $msg = str_replace('{{email}}', $email, $msg);
        // $msg = str_replace('{{login}}', $loginUrl, $msg);
        // if (is_object($user_exist)) {
        //     $msg = str_replace('{{password}}', "Use your existing password", $msg);
        // } else {
        //     $msg = str_replace('{{password}}', $password, $msg);
        // }

        $mail->content = $data['content'];
        $mail->save();

        SendEmail::dispatch($mail);
    }
}
