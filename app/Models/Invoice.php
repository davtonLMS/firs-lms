<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Invoice extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'invoice';

    function __construct(){
        parent::__construct();
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status');
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan');
    }

}
