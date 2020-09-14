<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Topic extends Model  {


    protected $table = 'topic';

    function __construct(){
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function module(){
        return $this->belongsTo('App\Models\Module');
    }

    public function resources(){
        return $this->hasMany('App\Models\Resource');
    }

    public function pryResource(){
        return $this->hasOne('App\Models\Resource')->where('primary',1);
    }
}
