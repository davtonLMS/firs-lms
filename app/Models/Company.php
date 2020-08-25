<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Company extends Model  {


    protected $table = 'company';

    function __construct(){
    }


    public function staffs(){
        return $this->hasMany('App\Models\CompanyStaff');
    }

    public function departments(){
        return $this->hasMany('App\Models\Department');
    }

}
