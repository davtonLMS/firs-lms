<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Group_staff extends Model  {


    protected $table = 'group_staff';

    function __construct(){
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Group');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
