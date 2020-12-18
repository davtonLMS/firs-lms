<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;
class Department extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'department';

    function __construct(){
        parent::__construct();
    }

    public function company()
    {
        return$this->belongsTo('App\Models\Company');
    }

    public function staff()
    {
        return$this->hasMany('App\User', 'department_id');
    }

}
