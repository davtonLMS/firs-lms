<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Otp extends Model  {


    protected $table = 'otp';

    function __construct(){
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
