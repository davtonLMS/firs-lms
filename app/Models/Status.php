<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Status extends Model  {


    protected $table = 'status';

    function __construct(){
    }

    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

    public static function getId($slug,$group=null){
        if(is_null($group))
            return DB::table('status')->where('slug',$slug)->pluck('id')->first();
        else
            return DB::table('status')->where('slug',$slug)->where('group',$group)->pluck('id')->first();
    }

}
