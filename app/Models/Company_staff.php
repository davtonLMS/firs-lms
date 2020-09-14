<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Company_staff extends Model  {


    protected $table = 'company_staff';

    function __construct(){
    }


    public function company(){
        return $this->belongsTo('App\Models\Company');
    }

    public function department(){
        return $this->belongsTo('App\Models\Department');
    }

    public function staff(){
        return $this->belongsTo('App\User', 'user_id');
    }

    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }

}
