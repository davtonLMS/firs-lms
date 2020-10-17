<?php

use App\Models\Access;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $name = 'View Dashboard';
        $slug = 'view-dashboard';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Staff and Learning Group';
        $slug = 'view-staff-and-learning-group';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Staff and Learning Group';
        $slug = 'manage-staff-and-learning-group';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Department';
        $slug = 'view-department';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }


        $name = 'Manage Department';
        $slug = 'manage-department';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Courses';
        $slug = 'view-courses';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Courses';
        $slug = 'manage-courses';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Certificates';
        $slug = 'view-certificates';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }


        $name = 'View Certificates';
        $slug = 'manage-certificates';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }


        $name = 'View Reports';
        $slug = 'view-reports';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Reports';
        $slug = 'manage-reports';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Webinar';
        $slug = 'view-Webinar';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Webinar';
        $slug = 'manage-webinar';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Billing & Subscription';
        $slug = 'view-billing-subscription';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'View Billing & Subscription';
        $slug = 'manage-billing-subscription';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Settings - Change Password';
        $slug = 'manage-settings-change-password';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Settings - Customize Dashboard';
        $slug = 'manage-settings-customize-dashboard';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $name = 'Manage Settings - Edit Company Profile';
        $slug = 'manage-settings-edit-company-profile';
        $exist = Access::where('slug',$slug)->first();
        if(!is_object($exist)){
            $access = new Access();
            $access->name = $name;
            $access->slug = $slug;
            $access->type = 'hr';
            $access->save();
        }

        $admin_access_array[0]['name'] = 'View Dashboard';
        $admin_access_array[0]['slug'] = 'view-dashboard';


        foreach ($admin_access_array as $aaa)
        {
            $exist = Access::where('slug',$aaa['slug'])
                ->where('type','admin')
                ->first();
            if(!is_object($exist)){
                $access = new Access();
                $access->name = $aaa['name'];
                $access->slug = $aaa['slug'];
                $access->type = 'admin';
                $access->save();
            }
        }


    }
}
