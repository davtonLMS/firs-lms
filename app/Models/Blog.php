<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Blog extends Model  {


    protected $table = 'blog';

    function __construct(){
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function videos()
    {
        return $this->hasMany('App\Models\Blogvideo');
    }

}
