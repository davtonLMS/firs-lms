<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Topic_asset extends Model  {


    protected $table = 'topic_asset';

    function __construct(){
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function topic(){
        return $this->belongsTo('App\Models\Topic');
    }
}
