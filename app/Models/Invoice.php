<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Invoice extends Model  {


    protected $table = 'invoice';

    function __construct(){
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status');
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan');
    }

}
