<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Webinar_register extends Model  implements Auditable {

    use \OwenIt\Auditing\Auditable;

    function __construct(){
        parent::__construct();
    }

    protected $table = 'webinar_register';



    public function webinar()
    {
        return $this->belongsTo('App\Models\Webinar','webinar_id');
    }


}
