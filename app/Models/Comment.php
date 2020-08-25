<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Comment extends Model  {


    protected $table = 'comment';

    function __construct(){
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
