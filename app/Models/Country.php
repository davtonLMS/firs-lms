<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Country extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'country';

    function __construct(){
        parent::__construct();
    }


}
