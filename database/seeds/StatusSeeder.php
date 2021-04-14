<?php

use App\Models\Status;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Status::where('slug','active')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Active',
                'slug' => 'active',
                'group' => 'account'
            ]);
        }

        $exist = Status::where('slug','inactive')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Inactive',
                'slug' => 'inactive',
                'group' => 'account'
            ]);
        }

        $exist = Status::where('slug','initiated')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Initiated',
                'slug' => 'initiated',
                'group' => 'txn'
            ]);
        }

        $exist = Status::where('slug','success')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Success',
                'slug' => 'success',
                'group' => 'txn'
            ]);
        }


        $exist = Status::where('slug','paid')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Paid',
                'slug' => 'paid',
                'group' => 'txn'
            ]);
        }

        $exist = Status::where('slug','unpaid')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Unpaid',
                'slug' => 'unpaid',
                'group' => 'txn'
            ]);
        }

        $exist = Status::where('slug','failed')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Failed',
                'slug' => 'failed',
                'group' => 'txn'
            ]);
        }

        $exist = Status::where('slug','approved')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Approved',
                'slug' => 'approved',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','denied')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Denied',
                'slug' => 'denied',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','completed')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Completed',
                'slug' => 'completed',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','uncompleted')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Uncompleted',
                'slug' => 'uncompleted',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','in-progress')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'In Progress',
                'slug' => 'in-progress',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','passed')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Passed',
                'slug' => 'passed',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','failed')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Failed',
                'slug' => 'failed',
                'group' => 'course'
            ]);
        }

        $exist = Status::where('slug','not-started')->first();
        if(!is_object($exist)){
            DB::table('status')->insert([
                'name' => 'Not Started',
                'slug' => 'not-started',
                'group' => 'course'
            ]);
        }

    }
}
