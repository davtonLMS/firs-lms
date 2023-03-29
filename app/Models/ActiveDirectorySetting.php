<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class ActiveDirectorySetting extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;



    protected $table = 'active_directory_settings';

    function __construct(){
        parent::__construct();
    }


//    public function user()
//    {
//        return $this->belongsTo('App\User');
//    }

}
