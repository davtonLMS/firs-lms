<?php

use App\Models\Course_assignment_type;
use App\Models\Videotype;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseAssignmentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $exist = Course_assignment_type::where('slug','department')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'Department',
                'slug' => 'department',
                'description' => 'Assigned To Department'
            ]);
        }


        $exist = Course_assignment_type::where('slug','group')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'Group',
                'slug' => 'group',
                'description' => 'Assigned To Group'
            ]);
        }

        $exist = Course_assignment_type::where('slug','learning-path')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'Learning Path',
                'slug' => 'learning-path',
                'description' => 'Assigned To Learning Path'
            ]);
        }

        $exist = Course_assignment_type::where('slug','all-staff')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'All Staff',
                'slug' => 'all-staff',
                'description' => 'Assigned To All Staffs'
            ]);
        }

        $exist = Course_assignment_type::where('slug','staff')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'Assigned To Staff'
            ]);
        }

        $exist = Course_assignment_type::where('slug','self-enrollment')->first();
        if(!is_object($exist)){
            DB::table('course_assignment_type')->insert([
                'name' => 'Self Enrollment',
                'slug' => 'self-enrollment',
                'description' => 'Staff self enrolled course'
            ]);
        }

    }
}
