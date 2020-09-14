<?php

namespace App\Jobs;

use App\Models\Course;
use App\Models\Course_assignment_type;
use App\Models\Course_group;
use App\Models\Course_user;
use App\Models\Group;
use App\Models\Group_staff;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignGroupCoursesToStaff implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    protected $group_staff;

    public function __construct(Group_staff $group_staff)
    {
        //
        $this->group_staff = $group_staff;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $group_staff = $this->group_staff;
        $user = User::find($group_staff->user_id);
        //get group courses
        $courses = Course_group::where('group_id',$group_staff->group_id)->get();

        $type_id = Course_assignment_type::getId('group');
        //assign courses to user
        foreach ($courses as $cou)
        {
            $course_user = new Course_user();
            $course_user->company_id = $user->company_id;
            $course_user->department_id = $user->department_id;
            $course_user->group_id = $group_staff->group_id;
            $course_user->course_id = $cou->course_id;
            $course_user->user_id = $user->id;
            $course_user->course_assignment_type_id = $type_id;
            $course_user->save();
        }
//        $this->group_staff
    }
}
