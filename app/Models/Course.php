<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Course extends Model  {


    protected $table = 'course';

    function __construct(){
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function resource()
    {
        return $this->hasMany('App\Models\Resource')->where('category_id', Category::getId('document'));
    }

    public function modules()
    {
        return $this->hasMany('App\Models\Module');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

}
