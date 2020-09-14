<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Resource extends Model  {


    protected $table = 'resource';

    function __construct(){
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function category(){
        return $this->belongsTo('App\Models\Category');
    }

    public function topic(){
        return $this->belongsTo('App\Models\Topic');
    }
}
