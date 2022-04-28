<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Mail extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    function __construct(){
        parent::__construct();
    }

    protected $table = 'mail';


    public function type()
    {
        return $this->belongsTo('App\Models\Mailertype','mailertype_id');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

}
