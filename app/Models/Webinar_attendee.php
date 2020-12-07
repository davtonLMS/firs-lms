<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Webinar_attendee extends Model  {


    protected $table = 'webinar_attendee';

    function __construct(){
    }

    public function webinar()
    {
        return $this->belongsTo('App\Models\Webinar','webinar_id');
    }


}
