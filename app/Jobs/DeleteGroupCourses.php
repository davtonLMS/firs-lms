<?php

namespace App\Jobs;

use App\Models\Course_assignment_type;
use App\Models\Course_department;
use App\Models\Course_group;
use App\Models\Course_user;
use App\Models\Group;
use App\Models\Group_staff;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DeleteGroupCourses implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $group;

    public function __construct(Group $group)
    {
        //
        $this->group = $group;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $group = $this->group;

        $type_id = Course_assignment_type::getId('group');

        //delete all courses from group
        Course_group::where('group_id', $group->id)
            ->delete();

        //delete all courses from group assigned to users
        Course_user::where('group_id',$group->id)
            ->where('course_assignment_type_id',$type_id)
            ->delete();

    }
}
