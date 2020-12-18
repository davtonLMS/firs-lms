<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

/**
 */
class Community_images extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'community_images';

    function __construct(){
        parent::__construct();
    }

    public function community()
    {
        return $this->belongsTo('App\Models\Community');
    }


}
