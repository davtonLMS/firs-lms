<?php

namespace App\Jobs;

use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_department;
use App\Models\Course_user;
use App\Models\Department;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeleteDepartmentCourses implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $department;

    public function __construct(Department $department)
    {
        $this->department = $department;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $department = $this->department;
        $type_id = Course_assignment_type::getId('department');

        //delete all courses from department
        Course_department::where('department_id', $department->id)
            ->delete();

        //delete all courses from department assigned to users
        Course_user::where('department_id',$department->id)
            ->where('course_assignment_type_id',$type_id)
            ->delete();
    }
}
