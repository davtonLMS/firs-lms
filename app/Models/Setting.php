<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Setting extends Model  {


    protected $table = 'setting';

    function __construct(){
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

}
