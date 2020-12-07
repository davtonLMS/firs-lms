<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Webinar extends Model  {


    protected $table = 'webinar';

    function __construct(){
    }

    public function medium()
    {
        return $this->belongsTo('App\Models\Category','category_id');
    }


}
