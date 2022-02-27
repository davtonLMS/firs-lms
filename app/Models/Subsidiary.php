<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Subsidiary extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'subsidiary';

    function __construct(){
        parent::__construct();
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function staff()
    {
        return $this->hasMany('App\User', 'subsidiary_id');
    }

}
