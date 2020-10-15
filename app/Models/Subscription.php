<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Subscription extends Model  {


    protected $table = 'subscription';

    function __construct(){
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

}
