<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Plan_item extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'plan_item';

    function __construct(){
        parent::__construct();
    }

}
