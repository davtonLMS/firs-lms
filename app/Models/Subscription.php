<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Subscription extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'subscription';

    function __construct(){
        parent::__construct();
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

}
