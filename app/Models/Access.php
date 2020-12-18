<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Access extends Model  implements Auditable {

    use \OwenIt\Auditing\Auditable;

    function __construct(){
        parent::__construct();
    }

    protected $table = 'access';


    public function accessRoute()
    {
        return $this->hasMany('App\Models\Access_routes','access_id');
    }

}
