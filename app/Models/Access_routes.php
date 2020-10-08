<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Access_routes extends Model  {


    protected $table = 'access_routes';

    function __construct(){
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function route()
    {
        return $this->belongsTo('App\Models\Route');
    }

    public function access()
    {
        return $this->belongsTo('App\Models\Access');
    }

}
