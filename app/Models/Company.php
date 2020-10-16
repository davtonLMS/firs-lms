<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Company extends Model  {


    protected $table = 'company';

    function __construct(){
    }


    public function staffs(){
        return $this->hasMany('App\User')->where('role_id', Role::getId('staff'));
    }

    public function departments(){
        return $this->hasMany('App\Models\Department');
    }

    public function currentSubscription(){
        $today = date('Y-m-d');
        return $this->hasOne('App\Models\Subscription')
            ->orderBy('id','desc')
            ->where('startdate','<=', $today)
            ->where('enddate','>=', $today)
            ->first();
    }

    public function subscription(){
        return $this->hasMany('App\Models\Subscription')->orderBy('id','desc');
    }

    public function location(){
        return $this->belongsTo('App\Models\Country');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status');
    }

    public function country()
    {
        return $this->belongsTo('App\Models\Country');
    }

}
