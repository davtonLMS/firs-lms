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

    public function scormResources(){
        return $this->hasMany('App\Models\Resource')->where('category_id',Category::getId('scorm','topic'));
    }

    public function videoResources(){
        return $this->hasMany('App\Models\Resource')->where('category_id',Category::getId('video','topic'));
    }

    public function docResources(){
        return $this->hasMany('App\Models\Resource')->where('category_id',Category::getId('document','topic'));
    }

    public function pryResource(){
        return $this->hasOne('App\Models\Resource')->where('primary',1);
    }
}
