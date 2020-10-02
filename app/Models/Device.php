<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Device extends Model  {


    protected $table = 'device';

    function __construct(){
    }

    public function user(){
        return $this->belongsTo('App\User');
    }
}
