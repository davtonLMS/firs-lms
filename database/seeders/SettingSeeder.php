<?php

use App\Models\Status;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = \App\Models\Setting::where('key','site_mode')->first();
        if(!is_object($exist)){
            DB::table('setting')->insert([
                'key' => 'site_mode',
                'value' => 'test',
            ]);
        }

        $exist = \App\Models\Setting::where('key','admin_email')->first();
        if(!is_object($exist)){
            DB::table('setting')->insert([
                'key' => 'admin_email',
                'value' => 'oluwafemikorede@gmail.com',
            ]);
        }

    }
}
