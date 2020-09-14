<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_group extends Model  {


    protected $table = 'course_group';

    function __construct(){
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Group');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

}
