<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Quiz_option extends Model  {

    protected $table = 'quiz_option';

    function __construct(){
    }

    public function quiz(){
        return $this->belongsTo('App\Models\Quiz');
    }

}
