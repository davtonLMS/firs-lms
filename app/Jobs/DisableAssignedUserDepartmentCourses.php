<?php

namespace App\Jobs;

use App\Models\Course_assignment_type;
use App\Models\Course_user;
use App\Models\Status;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DisableAssignedUserDepartmentCourses implements ShouldQueue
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

        $type_id = Course_assignment_type::getId('department');

        Course_user::where('department_id',$user->department_id)
            ->where('user_id',$user->id)
            ->where('course_assignment_type_id',$type_id)
            ->update(['status_id' => Status::getId('inactive')]);
    }
}
