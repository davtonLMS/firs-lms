<?php

use App\Models\Role;
use App\Models\Status;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Role::where('slug','super-admin')->first();
        if(!is_object($exist)){
            DB::table('role')->insert([
                'name' => 'Super-Admin',
                'slug' => 'super-admin',
            ]);
        }

        $exist = Role::where('slug','admin')->first();
        if(!is_object($exist)){
            DB::table('role')->insert([
                'name' => 'Admin',
                'slug' => 'admin',
            ]);
        }

        $exist = Role::where('slug','hr')->first();
        if(!is_object($exist)){
            DB::table('role')->insert([
                'name' => 'HR',
                'slug' => 'hr',
            ]);
        }

        $exist = Role::where('slug','user')->first();
        if(!is_object($exist)){
            DB::table('role')->insert([
                'name' => 'User',
                'slug' => 'user',
            ]);
        }

        $exist = Role::where('slug','staff')->first();
        if(!is_object($exist)){
            DB::table('role')->insert([
                'name' => 'Staff',
                'slug' => 'staff',
            ]);
        }

    }
}
