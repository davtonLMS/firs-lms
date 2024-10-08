<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;
    // use \OwenIt\Auditing\Auditable;

    protected $table = 'survey_responses';

    function __construct(){
        parent::__construct();
    }

    protected $fillable = [
        'course_user_id',
        'user_id',
        'question_1',
        'question_2',
        'question_3',
        'question_4',
        'question_5',
        'question_6',
        'question_7',
        'question_8',
    ];

    public function course_user()
    {
        return $this->hasMany(Course_user::class,'id', 'course_user_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }


}
