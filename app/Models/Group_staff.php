<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Group_staff extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'group_staff';

    function __construct(){
        parent::__construct();
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Group');
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }

}
