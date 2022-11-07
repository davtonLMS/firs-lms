<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Course_user extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_user';

    function __construct(){
        parent::__construct();
    }

    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }

    public function course(){
        return $this->belongsTo('App\Models\Course', 'course_id');
    }

    public function duration(){
        return $this->hasOne('App\Models\Course_duration')->latest();
    }

//    public function phone()
//    {
//        return $this->hasOne('App\Model\PhoneNumber')->latest();
//    }

    public function status(){
        return $this->belongsTo('App\Models\Status', 'status_id');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company');
    }

    public function department(){
        return $this->belongsTo('App\Models\Department');
    }

    public function assignmentType(){
        return $this->belongsTo('App\Models\Course_assignment_type','course_assignment_type_id');
    }

    public function courseMode(){
        return $this->belongsTo('App\Models\CourseMode','course_mode_id');
    }
}
