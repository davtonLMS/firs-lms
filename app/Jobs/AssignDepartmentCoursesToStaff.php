<?php

namespace App\Jobs;

use App\Models\Course_assignment_type;
use App\Models\Course_department;
use App\Models\Course_group;
use App\Models\Course_user;
use App\Models\Department;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignDepartmentCoursesToStaff implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $user = $this->user;
//        $user = User::find($group_staff->user_id);
        //get department courses
        $courses = Course_department::where('department_id',$user->department_id)->get();

        $type_id = Course_assignment_type::getId('department');
        //assign courses to user
        foreach ($courses as $cou)
        {
            $course_user = new Course_user();
            $course_user->company_id = $user->company_id;
            $course_user->department_id = $user->department_id;
            $course_user->course_id = $cou->course_id;
            $course_user->user_id = $user->id;
            $course_user->course_assignment_type_id = $type_id;
            $course_user->save();
        }
    }
}
