<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Module extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'module';

    function __construct(){
        parent::__construct();
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function topics(){
        return $this->hasMany('App\Models\Topic')->orderBy('position','asc');
    }

    public function quiz(){
        return $this->hasMany('App\Models\Quiz','module_id');
    }
}
