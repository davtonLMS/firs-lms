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

    public function staffs(){
        return $this->hasMany('App\Models\User', 'staff_id');
    }
}
