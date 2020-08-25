<?php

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
        $content .= "We're glad you signed up for ".getConfig('app.name')." <br><br>";
        $content .= 'Please <a href="{{verifylink}}" target="_blank">click here</a> to verify your email<br><br>';
        $content .= "Once again, welcome to ".getConfig('app.name')." <br>";

        $exist = \App\Models\Emailcontent::where('slug','welcome-email')->first();
        if(!is_object($exist)){
            DB::table('emailcontent')->insert([
                'name' => 'Welcome Email',
                'slug' => 'welcome-email',
                'content'=>$content,
            ]);
        }


        $content = 'Hello HR,<br><br>';
        $content .= "Your company has just been onboarded on " . config('app.name') . ", please find details below...<br><br>";
        $content .= 'Company: <b>{{company}}</b><br>';
        $content .= 'Sub-domain: <b>{{domain}}</b><br>';

        $exist = \App\Models\Emailcontent::where('slug','welcome-hr')->first();
        if(!is_object($exist)){
            DB::table('emailcontent')->insert([
                'name' => 'Welcome HR',
                'slug' => 'welcome-hr',
                'content'=>$content,
            ]);
        }



//        $content = 'Hello {{name}},<br><br>';
//        $content .= "Your {{bank}} Account with {{accountno}} has been credited with the sum of {{amount}} <br><br>";
//
//        $exist = \App\Models\Emailcontent::where('slug','success-repayment')->first();
//        if(!is_object($exist)){
//            DB::table('emailcontent')->insert([
//                'name' => 'Success Repayment',
//                'slug' => 'success-repayment',
//                'content'=>$content,
//            ]);
//        }



//        $content = 'Hello {{officername}},<br><br>';
//        $content .= "A customer named {{username}} has been assigned to you.<br><br>";
//
//        $exist = \App\Models\Emailcontent::where('slug','account-assign')->first();
//        if(!is_object($exist)){
//            DB::table('emailcontent')->insert([
//                'name' => 'Account Assignment',
//                'slug' => 'account-assign',
//                'content'=>$content,
//            ]);
//        }

    }
}
