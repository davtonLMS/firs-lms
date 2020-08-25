<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CourseRating extends Model  {


    protected $table = 'course_rating';

    function __construct(){
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

}
