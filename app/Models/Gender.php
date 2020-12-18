<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Gender extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'gender';

    function __construct(){
        parent::__construct();
    }

    public function user(){
        return $this->hasMany('App\User');
    }
}
