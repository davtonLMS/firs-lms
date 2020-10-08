<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Access_user extends Model  {


    protected $table = 'access_user';

    function __construct(){
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
