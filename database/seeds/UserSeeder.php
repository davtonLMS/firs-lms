<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = User::where('email','admin@davtonlearn.com')->first();
        if(!is_object($exist)){
            User::create([
                'firstname' => 'Super',
                'lastname' => 'Admin',
                'role_id' => 1,
                'email_verified_at' => date('Y-m-d'),
                'email' => 'admin@davtonlearn.com',
                'password' => Hash::make('123'),
            ]);
        }

    }
}
