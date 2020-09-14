<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_department extends Model  {


    protected $table = 'course_department';

    function __construct(){
    }

    public function department()
    {
        return $this->belongsTo('App\Models\Department');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

}
