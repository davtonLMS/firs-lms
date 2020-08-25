<?php

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Plan::where('min_staff','1')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '1',
                'max_staff' => '5',
                'annual_cost' => 0,
            ]);
        }

        $exist = Plan::where('min_staff','6')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '6',
                'max_staff' => '10',
                'annual_cost' => '20000',
            ]);
        }


        $exist = Plan::where('min_staff','11')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '11',
                'max_staff' => '20',
                'annual_cost' => '15000',
            ]);
        }

        $exist = Plan::where('min_staff','21')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '21',
                'max_staff' => '50',
                'annual_cost' => '12000',
            ]);
        }

    }
}
