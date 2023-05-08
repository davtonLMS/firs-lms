<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CourseAssignHistory extends Model
{
    protected $table = 'course_assign_history';
    use HasFactory;


    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function SaveAssignment(int $course_id, $company_id, $course_duration_id, $staffCount,string $startDate,string $endDate,string $section, string $reference){
        $this->course_id = $course_id;
        $this->company_id = $company_id;
        $this->course_duration_id = $course_duration_id;
        $this->staff_count = $staffCount;
        $this->duration_start = $startDate;
        $this->duration_end = $endDate;
        $this->section = $section;
        $this->reference = $reference;
        $this->save();
    }
}
