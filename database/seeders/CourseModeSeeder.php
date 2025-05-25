<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CourseMode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CourseModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $exist = CourseMode::where('slug','assigned')->first();
        if(!is_object($exist)){
            DB::table('course_mode')->insert([
                'name' => 'Assigned',
                'slug' => 'assigned',
            ]);
        }

        $exist = CourseMode::where('slug','requested')->first();
        if(!is_object($exist)){
            DB::table('course_mode')->insert([
                'name' => 'Requested',
                'slug' => 'requested',
            ]);
        }

        $exist = CourseMode::where('slug','self-enrolled')->first();
        if(!is_object($exist)){
            DB::table('course_mode')->insert([
                'name' => 'Self-enrolled',
                'slug' => 'self-enrolled',
            ]);
        }

    }
}
