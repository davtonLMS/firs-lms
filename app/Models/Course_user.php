<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Course_user extends Model implements Auditable
{

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_user';

    function __construct()
    {
        parent::__construct();
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course', 'course_id');
    }

    public function duration()
    {
        return $this->belongsTo('App\Models\Course_duration', 'course_duration_id');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status', 'status_id');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function department()
    {
        return $this->belongsTo('App\Models\Department');
    }

    public function assignmentType()
    {
        return $this->belongsTo('App\Models\Course_assignment_type', 'course_assignment_type_id');
    }

    public function courseMode()
    {
        return $this->belongsTo('App\Models\CourseMode', 'course_mode_id');
    }

    public function learningPathDuration()
    {
        return $this->hasOneThrough(
            Learning_path_duration::class, // Final model
            Learning_path::class,         // Intermediate model
            'id',                        // Foreign key on learning_paths (local to CourseUser)
            'learning_path_id',          // Foreign key on learning_path_durations
            'learning_path_id',          // Local key on course_user
            'id'                         // Local key on learning_paths
        );
    }
}
