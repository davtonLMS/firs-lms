<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Course extends Model implements Auditable{

    use \OwenIt\Auditing\Auditable;

    function __construct(){
        parent::__construct();
    }

    protected $table = 'course';

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

//    public function duration()
//    {
//        return $this->belongsTo('App\Models\Course_duration');
//    }

//    public function duration(){
//        return $this->hasOne('App\Models\Course_duration')->latest();
//    }

    public function courseDuration(){
        return $this->hasOne('App\Models\Course_duration')->latest();
    }


    public function resource()
    {
        return $this->hasMany('App\Models\Resource')->where('category_id', Category::getId('document'));
    }

    public function modules()
    {
        return $this->hasMany('App\Models\Module');
    }

    public function quiz()
    {
        return $this->hasMany('App\Models\Quiz');
    }

    public function course_rating()
    {
        return $this->hasMany('App\Models\Course_rating','course_id');
    }

    public function views()
    {
        return $this->hasMany('App\Models\Course_view','course_id');
    }


    public function company()
    {
        return $this->belongsTo('App\Models\Company','company_id');
    }

    public function type()
    {
        return $this->belongsTo('App\Models\Course_type', 'course_type_id');
    }

    public function scorm_type()
    {
        return $this->belongsTo('App\Models\Scorm_type', 'scorm_type_id');
    }

    public function course_type()
    {
        return $this->belongsTo('App\Models\Course_type', 'course_type_id');
    }

    protected static function boot()
    {
        parent::boot();
    }

}
