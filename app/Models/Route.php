<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Route extends Model  {


    protected $table = 'route';

    function __construct(){
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
