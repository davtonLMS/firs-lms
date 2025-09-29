<?php

namespace Database\Seeders;

use App\Models\Course_type;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exist = Course_type::where('slug','non-scorm')->first();
        if(!is_object($exist)){
            DB::table('course_type')->insert([
                'name' => 'Non Scorm',
                'slug' => 'non-scorm',
            ]);
        }

        $exist = Course_type::where('slug','scorm')->first();
        if(!is_object($exist)){
            DB::table('course_type')->insert([
                'name' => 'Scorm',
                'slug' => 'scorm',
            ]);
        }
    }
}
