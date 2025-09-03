<?php

use App\Models\Gender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Gender::where('slug','female')->first();
        if(!is_object($exist)){
            DB::table('gender')->insert([
                'name' => 'Female',
                'slug' => 'female',
            ]);
        }

        $exist = Gender::where('slug','male')->first();
        if(!is_object($exist)){
            DB::table('gender')->insert([
                'name' => 'Male',
                'slug' => 'male',
            ]);
        }

    }
}
