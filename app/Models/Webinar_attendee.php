<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Webinar_attendee extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'webinar_attendee';

    function __construct(){
        parent::__construct();
    }

    public function webinar()
    {
        return $this->belongsTo('App\Models\Webinar','webinar_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }

}
