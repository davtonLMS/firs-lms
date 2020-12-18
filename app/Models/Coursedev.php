<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Coursedev extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'coursedev';

    function __construct(){
        parent::__construct();
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
