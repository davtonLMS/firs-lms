<?php

namespace App\Jobs;

use App\Models\Course_assignment_type;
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

class DisableAssignedUserGroupCourses implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $group;

    public function __construct(Group_staff $group)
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

        Course_user::where('group_id',$group->id)
            ->where('user_id',$group->user_id)
            ->where('course_assignment_type_id',$type_id)
            ->update(['status_id' => Status::getId('inactive')]);

    }
}
