<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Card extends Model  {


    protected $table = 'card';

    function __construct(){
    }

    public function user(){
        return $this->belongsTo('App\User');
    }
}
