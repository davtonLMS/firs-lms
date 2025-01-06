<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCalenderStaff extends Model
{
    use HasFactory;
    protected $table = 'training_calender_staff';

    function __construct(){
        parent::__construct();
    }

    public function users(){
        return $this->belongsTo('App\User', 'user_id');
    }
    public function trainingCalender(){
        return $this->belongsTo('App\Models\Trainingcalender', 'trainingcalender_id');
    }
    public function training(){
        return $this->belongsTo('App\Models\Training', 'trainingcalender_id', 'trainingcalender_id');
    }
}
