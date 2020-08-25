<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Commentlike extends Model  {


    protected $table = 'commentlike';

    function __construct(){
    }


    public function comment()
    {
        return $this->belongsTo('App\Models\Comment');
    }

}
