<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Certificate extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'certificate';

    function __construct(){
        parent::__construct();
    }

    public function certificate_users()
    {
        return $this->hasMany('App\Models\Certificate_user');
    }


}
