<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Group extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'group';

    function __construct(){
        parent::__construct();
    }

    public function staff()
    {
        return $this->hasMany('App\Models\Group_staff');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function course()
    {
        return $this->hasMany('App\Models\Course_group');
    }
}
