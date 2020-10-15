<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Group extends Model  {


    protected $table = 'group';

    function __construct(){
    }

    public function staff()
    {
        return $this->hasMany('App\Models\Group_staff');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function course()
    {
        return $this->hasMany('App\Models\Course_group');
    }
}
