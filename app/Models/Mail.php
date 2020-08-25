<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mail extends Model {

    protected $table = 'mail';


    function __construct(){
    }

    public function type()
    {
        return $this->belongsTo('App\Models\Mailertype','mailertype_id');
    }

}
