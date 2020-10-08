<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaction extends Model  {


    protected $table = 'transaction';

    function __construct(){
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function subscription()
    {
        return $this->belongsTo('App\Models\Subscription');
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan');
    }

    public function webinar()
    {
        return $this->belongsTo('App\Models\Webinar');
    }

}
