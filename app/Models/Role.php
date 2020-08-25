<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Role extends Model  {


    protected $table = 'role';

    function __construct(){
    }

    public function users(){
        return $this->hasMany('App\User');
    }

    public static function getId($slug){
        return DB::table('role')->where('slug',$slug)->pluck('id')->first();
    }


}
