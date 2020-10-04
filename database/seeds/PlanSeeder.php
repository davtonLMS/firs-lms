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

        $exist = Plan::where('min_staff','51')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '51',
                'max_staff' => '150',
                'annual_cost' => '10000',
            ]);
        }


        $exist = Plan::where('min_staff','151')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '151',
                'max_staff' => '200',
                'annual_cost' => '85000',
            ]);
        }

        $exist = Plan::where('min_staff','201')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '201',
                'max_staff' => '300',
                'annual_cost' => '8000',
            ]);
        }

        $exist = Plan::where('min_staff','301')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '301',
                'max_staff' => '400',
                'annual_cost' => '7500',
            ]);
        }

        $exist = Plan::where('min_staff','401')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '401',
                'max_staff' => '500',
                'annual_cost' => '6000',
            ]);
        }

        $exist = Plan::where('min_staff','501')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '501',
                'max_staff' => '1000',
                'annual_cost' => '5000',
            ]);
        }

        $exist = Plan::where('min_staff','1001')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '1001',
                'max_staff' => '2000',
                'annual_cost' => '4250',
            ]);
        }

        $exist = Plan::where('min_staff','2001')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '2001',
                'max_staff' => '3000',
                'annual_cost' => '4000',
            ]);
        }

        $exist = Plan::where('min_staff','3001')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '3001',
                'max_staff' => '4000',
                'annual_cost' => '2500',
            ]);
        }

        $exist = Plan::where('min_staff','4001')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '4001',
                'max_staff' => '5000',
                'annual_cost' => '2400',
            ]);
        }

        $exist = Plan::where('min_staff','5001')->first();
        if(!is_object($exist)){
            DB::table('plan')->insert([
                'min_staff' => '5001',
                'max_staff' => '0',
                'annual_cost' => '2000',
            ]);
        }

    }
}
