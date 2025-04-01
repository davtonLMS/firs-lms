<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainingcalender extends Model
{
    use HasFactory;
    protected $table = 'trainingcalenders';

    function __construct(){
        parent::__construct();
    }

    public function training(){
        return $this->hasMany('App\Models\Training');
    }

    public function calender_staffs(){
        return $this->hasMany('App\Models\TrainingCalenderStaff');
    }

    public function company(){
        return $this->belongsTo('App\Models\Company');
    }
}
