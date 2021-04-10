<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz_result extends Model
{
    use HasFactory;

    protected $table = 'quiz_result';

    public function company(){
        return $this->belongsTo('App\Models\Company');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function quiz(){
        return $this->belongsTo('App\Models\Quiz');
    }

}
