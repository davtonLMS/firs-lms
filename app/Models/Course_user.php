<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_user extends Model  {


    protected $table = 'course_user';

    function __construct(){
    }

    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company');
    }

    public function department(){
        return $this->belongsTo('App\Models\Department');
    }

    public function assignmentType(){
        return $this->belongsTo('App\Models\Course_assignment_type');
    }
}
