<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Access extends Model  {


    protected $table = 'access';

    function __construct(){
    }


    public function accessRoute()
    {
        return $this->hasMany('App\Models\Access_routes','access_id');
    }

}
