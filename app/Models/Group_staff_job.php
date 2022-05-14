<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Group_staff_job extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'group_staff_job';

    function __construct(){
        parent::__construct();
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Group');
    }

}
