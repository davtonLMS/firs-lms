<?php

namespace Database\Seeders;

use App\Models\Access;
use App\Models\Email_notification;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmailNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $name = 'Assign Course';
        $slug = 'assign-course';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Assign Webinar';
        $slug = 'assign-webinar';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }


        $name = 'Learning Group Assignment';
        $slug = 'add-group';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Learning Path Assigned';
        $slug = 'learning-path';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Course Reminders';
        $slug = 'course-reminder';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Certificate';
        $slug = 'certificate';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Email For Content Marketing And Growth';
        $slug = 'marketing';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

        $name = 'Free Trial Plan Expired';
        $slug = 'expired-free-trial';
        $exist = Email_notification::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Email_notification();
            $access->name = $name;
            $access->slug = $slug;
            $access->save();
        }

    }
}
