<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Commentlike extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'commentlike';

    function __construct(){
        parent::__construct();
    }


    public function comment()
    {
        return $this->belongsTo('App\Models\Comment');
    }

}
