<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseProgressTracker extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = "course_progress_tracker";
}
