<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Blogvideo extends Model  {


    protected $table = 'blogvideo';

    function __construct(){
    }

    public function blog()
    {
        return $this->belongsTo('App\Models\Blog');
    }

}
