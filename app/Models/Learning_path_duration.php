<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Learning_path_duration extends Model
{
    use HasFactory;

    protected $table = 'learning_path_durations';

    function __construct(){
        parent::__construct();
    }
}
