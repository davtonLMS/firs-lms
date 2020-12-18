<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Resource extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'resource';

    function __construct(){
        parent::__construct();
    }

    public function course(){
        return $this->belongsTo('App\Models\Course');
    }

    public function category(){
        return $this->belongsTo('App\Models\Category');
    }

    public function topic(){
        return $this->belongsTo('App\Models\Topic');
    }
}
