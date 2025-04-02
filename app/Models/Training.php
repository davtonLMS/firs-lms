<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;
    protected $table = 'trainings';

    function __construct(){
        parent::__construct();
    }

    public function trainingCalender(){
        return $this->belongsTo('App\Models\Trainingcalender', '	trainingcalender_id');
    }

    public function students(){
        return $this->hasMany('App\Models\TrainingCalenderStaff', 'training_id');
    }

}
