<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;


class Company extends Model implements Auditable
{

    use \OwenIt\Auditing\Auditable;


    protected $table = 'company';

    protected $guarded = [];

    function __construct()
    {
        parent::__construct();
    }


    public function courses()
    {
        return $this->hasMany('App\Models\Course_company');
    }

    public function staffs()
    {
        return $this->hasMany('App\User')->where('role_id', Role::getId('staff'));
    }

    public function users()
    {
        return $this->hasMany('App\User');
    }

    public function departments()
    {
        return $this->hasMany('App\Models\Department');
    }

    public function currentSubscription()
    {
        $today = date('Y-m-d');
        return $this->hasOne('App\Models\Subscription')
            ->orderBy('id', 'desc')
            ->where('startdate', '<=', $today)
            ->where('enddate', '>=', $today)
            ->first();
    }

    public function currentExpiredSubscription()
    {
        return $this->subscription()
            ->whereDate('enddate', '<=', now())
            ->first();
    }

    public function subscription()
    {
        return $this->hasMany('App\Models\Subscription')->orderBy('id', 'desc');
    }

    public function location()
    {
        return $this->belongsTo('App\Models\Country', 'country_id');
    }

    public function certificate()
    {
        return $this->belongsTo('App\Models\Certificate', 'certificate_id');
    }
    public function physicalcertificate()
    {
        return $this->belongsTo('App\Models\Certificate', 'physical_calender_id');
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
