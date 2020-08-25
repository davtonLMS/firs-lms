<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Gender extends Model  {

    protected $table = 'gender';

    function __construct(){
    }

    public function user(){
        return $this->hasMany('App\User');
    }
}
