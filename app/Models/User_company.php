<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class User_company extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'user_company';

    function __construct(){
        parent::__construct();
    }

    public function user(){
        return $this->belongsTo('App\User', 'user_id');
    }

    public function company(){
        return $this->hasMany('App\Models\Company','company_id');
    }
}
