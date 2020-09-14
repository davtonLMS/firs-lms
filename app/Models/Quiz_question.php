<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Quiz_question extends Model  {

    protected $table = 'quiz_question';

    function __construct(){
    }

    public function quiz(){
        return $this->belongsTo('App\Models\Quiz');
    }


}
