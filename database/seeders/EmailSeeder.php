<?php

namespace Database\Seeders;

use App\Models\Emailcontent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $content = 'Hello <span style="color:#009cb2;">{{name}}</span>,<br><br>';
        $content .= "We're glad you signed up for " . getConfig('app.name') . " <br><br>";
        $content .= 'Please <a href="{{verifylink}}" target="_blank">click here</a> to verify your email<br><br>';
        $content .= "Once again, welcome to " . getConfig('app.name') . " <br>";

        $exist = \App\Models\Emailcontent::where('slug', 'welcome-email')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Welcome Email',
                'slug' => 'welcome-email',
                'content' => $content,
            ]);
        }


        $content = 'Hello HR,<br><br>';
        $content .= "Your company has just been onboarded on " . config('app.name') . ", please find details below...<br><br>";
        $content .= 'Company: <b>{{company}}</b><br>';
        $content .= 'Sub-domain: <b>{{domain}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'welcome-hr')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Welcome HR',
                'slug' => 'welcome-hr',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{name}},<br><br>';
        $content .= "Your company has just onboarded you on " . config('app.name') . ", as a staff, please see details below...<br><br>";
        $content .= 'Portal: <b>{{url}}</b><br>';
        $content .= 'Username: <b>{{email}}</b><br>';
        $content .= 'Temporary Password: <b>{{password}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'welcome-staff')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Welcome Staff',
                'slug' => 'welcome-staff',
                'content' => $content,
            ]);
        }


        $content = 'Hello HR,<br><br>';
        $content .= "Your company has just paid for a subscription successfully, see details below....<br><br>";
        $content .= 'Staff Count: <b>{{staff_count}}</b><br>';
        $content .= 'Duration: <b>{{frequency}}</b><br>';
        $content .= 'Cost: <b>{{cost}}</b><br>';
        $content .= 'Start Date: <b>{{startdate}}</b><br>';
        $content .= 'End Date: <b>{{enddate}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'new-subscription')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'New Subscription',
                'slug' => 'new-subscription',
                'content' => $content,
            ]);
        }


        $content = 'Hello Admin,<br><br>';
        $content .= "A company just paid for a subscription, see details below....<br><br>";
        $content .= 'Company: <b>{{company}}</b><br>';
        $content .= 'Staff Count: <b>{{staff_count}}</b><br>';
        $content .= 'Duration: <b>{{frequency}}</b><br>';
        $content .= 'Cost: <b>{{cost}}</b><br>';
        $content .= 'Start Date: <b>{{startdate}}</b><br>';
        $content .= 'End Date: <b>{{enddate}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'new-subscription-admin')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'New Subscription Admin',
                'slug' => 'new-subscription-admin',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{name}},<br><br>';
        $content .= "You have just been onboarded on {{url}} as an HR, find details below...<br><br>";
        $content .= 'Email: <b>{{email}}</b><br>';
        $content .= 'Password: <b>{{password}}</b><br>';

        $exist = Emailcontent::where('slug', 'add-hr')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Add HR',
                'slug' => 'add-hr',
                'content' => $content,
            ]);
        }

        $content = "<p>Hello {{name}},<br><br>";
        $content .= "Thank you for choosing us. We appreciate you</p> ";
        $content .= "<p>As a courtesy reminder, please be informed that there is a pending renewal for your subscription in the next {{days}} day(s).<br><br> See details below...</p>";
        $content .= 'Due Date: <b>{{duedate}}</b><br>';
        $content .= 'Amount Due: <b>{{amount}}</b><br>';
        $content .= 'Plan Count: <b>{{staff_count}}</b><br>';

        $exist = Emailcontent::where('slug', 'invoice-notification')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Invoice Notification',
                'slug' => 'invoice-notification',
                'content' => $content,
            ]);
        }


        $content = "<p>Hello Admin,<br><br>";
        $content .= "A staff just requested for a course, see details below.</p> ";
        $content .= 'Course: <b>{{courseName}}</b><br>';
        $content .= 'Staff: <b>{{userName}}</b><br>';
        $content .= 'Request Date: <b>{{requestDate}}</b><br>';

        $exist = Emailcontent::where('slug', 'course-request')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Course Request',
                'slug' => 'course-request',
                'content' => $content,
            ]);
        }


        $content = "<p>Hello Hr,<br><br>";
        $content .= "A webinar has been created, see details below.</p> ";
        $content .= 'Name: <b>{{name}}</b><br>';
        $content .= 'Date: <b>{{date}}</b><br>';
        $content .= 'Time: <b>{{time}}</b><br>';
        $content .= 'Participants: <b>{{participants}}</b><br>';

        $exist = Emailcontent::where('slug', 'webinar-to-hr')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Webinar To Hr',
                'slug' => 'webinar-to-hr',
                'content' => $content,
            ]);
        }


        $content = "<p>Hello {{username}},<br><br>";
        $content .= "A webinar has been created, see details below.</p> ";
        $content .= 'Name: <b>{{name}}</b><br>';
        $content .= 'Date: <b>{{date}}</b><br>';
        $content .= 'Time: <b>{{time}}</b><br>';
        $content .= 'Link: <b>{{link}}</b><br>';

        $exist = Emailcontent::where('slug', 'webinar-to-staff')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Webinar To Staff',
                'slug' => 'webinar-to-staff',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{name}},<br><br>';
        $content .= "You have just been added to a learning group on " . config('app.name') . ", see details below...<br><br>";
        $content .= 'Learning Group: <b>{{group}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'add-group')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Add To A Learning Group',
                'slug' => 'add-group',
                'content' => $content,
            ]);
        }

        $content = 'Hello {{name}},<br><br>';
        $content .= "You have just been assigned a course on " . config('app.name') . ", see details below...<br><br>";
        $content .= 'Course: <b>{{course}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'add-course')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Assign Course To Staff',
                'slug' => 'add-course',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{name}},<br><br>';
        $content .= "You have just been added to a Learning Path on " . config('app.name') . ", see details below...<br><br>";
        $content .= 'Learning Path: <b>{{path}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'add-path')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Add To A Learning Path',
                'slug' => 'add-path',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{userName}},<br><br>';
        $content .= "You have just been added to a Learning Path on " . config('app.name') . ", see details below...<br><br>";
        $content .= 'Learning Path: <b>{{learningPath}}</b><br>';
        $content .= 'Course: <b>{{courseName}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'add-path-course')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Add Course To A Learning Path',
                'slug' => 'add-path-course',
                'content' => $content,
            ]);
        }


        $content = "<p>Hello {{userName}},<br><br>";
        $content .= "This is a reminder that you are yet to start your course assigned to you on {{dateAssigned}}. See Details below...</p> ";
        $content .= 'Course: <b>{{courseName}}</b><br>';
        $content .= 'Date Assigned: {{dateAssigned}}<b></b><br>';

        $exist = Emailcontent::where('slug', 'course-reminder')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Course Reminder',
                'slug' => 'course-reminder',
                'content' => $content,
            ]);
        }


        $content = 'Hello {{name}},<br><br>';
        $content .= "We hope you enjoyed your free trial on our platform. Please note that your company's free trial has now expired. To continue enjoying uninterrupted access to your dashboard and features, kindly subscribe to a suitable plan.<br><br>";
        $content .= 'Staff Count: <b>{{staff_count}}</b><br>';
        $content .= 'Trial Start Date: <b>{{startdate}}</b><br>';
        $content .= 'Trial End Date: <b>{{enddate}}</b><br><br>';
        $content .= 'For subscription or assistance, please reach out to us at <a href="mailto:{{support_email}}">{{support_email}}</a>.<br><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'expired-free-trial')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Free Trial Plan Expired',
                'slug' => 'expired-free-trial',
                'content' => $content,
            ]);
        }

        $content = 'Hello {{name}},<br><br>';
        $content .= "We hope you're enjoying your experience on our platform.<br><br>";
        $content .= "Please note that your organization has reached the maximum number of users allowed on your current subscription plan. As a result, you will not be able to add new users until your plan is upgraded.<br><br>";
        $content .= 'Allowed Staff Limit: <b>{{plan_limit}}</b><br>';
        $content .= 'Current Staff Count: <b>{{staff_count}}</b><br><br>';
        $content .= 'To upgrade your plan or for further assistance, kindly reach out to us at <a href="mailto:{{support_email}}">{{support_email}}</a>.<br><br>';
        $content .= 'Thank you for choosing us.<br><br>';

        $exist = \App\Models\Emailcontent::where('slug', 'plan-user-limit-reached')->first();
        if (!is_object($exist)) {
            DB::table('emailcontent')->insert([
                'name' => 'Plan User Limit Reached',
                'slug' => 'plan-user-limit-reached',
                'content' => $content,
            ]);
        }
    }
}
