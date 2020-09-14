<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Module extends Model  {


    protected $table = 'module';

    function __construct(){
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function topics(){
        return $this->hasMany('App\Models\Topic')->orderBy('position','asc');
    }
}
