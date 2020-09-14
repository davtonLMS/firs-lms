<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_assignment_type extends Model  {


    protected $table = 'course_assignment_type';

    function __construct(){
    }

    public static function getId($slug){
        return DB::table('course_assignment_type')->where('slug',$slug)->pluck('id')->first();
    }

}
