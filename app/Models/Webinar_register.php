<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Webinar_register extends Model  {


    protected $table = 'webinar_register';

    function __construct(){
    }

    public function webinar()
    {
        return $this->belongsTo('App\Models\Webinar','webinar_id');
    }


}
