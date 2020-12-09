<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Learning_path_staff extends Model  {

    protected $table = 'learning_path_staff';

    function __construct(){
    }

    public function learningPath(){
        return $this->belongsTo('App\Models\Learning_path');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }



}
