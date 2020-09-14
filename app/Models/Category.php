<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Category extends Model  {


    protected $table = 'category';

    function __construct(){
    }


    public static function getId($slug){
        return DB::table('category')->where('slug',$slug)->pluck('id')->first();
    }

}
