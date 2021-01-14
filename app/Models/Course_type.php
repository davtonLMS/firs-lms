<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course_type extends Model
{
    use HasFactory;

    protected $table = 'course_type';

    public static function getId($slug){
        return DB::table('course_type')->where('slug',$slug)->pluck('id')->first();
    }
}
