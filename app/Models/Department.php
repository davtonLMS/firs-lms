<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Department extends Model  {


    protected $table = 'department';

    function __construct(){
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

    public function company()
    {
        return$this->belongsTo('App\Models\Company');
    }

    public function staff()
    {
        return$this->hasMany('App\Models\CompanyStaff', 'department_id');
    }

}
