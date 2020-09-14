<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Learning_path extends Model  {


    protected $table = 'learning_path';

    function __construct(){
    }

    public function levels()
    {
        return $this->hasMany('App\Models\Learning_path_level', 'learning_path_id', 'id');
    }

}
