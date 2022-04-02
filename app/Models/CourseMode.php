<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CourseMode extends Model{

    function __construct(){
        parent::__construct();
    }

    protected $table = 'course_mode';

    public static function getId($slug){
        return DB::table('course_mode')->where('slug',$slug)->pluck('id')->first();
    }

}
