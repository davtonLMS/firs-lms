<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_company extends Model  {


    protected $table = 'course_company';

    function __construct(){
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

}
