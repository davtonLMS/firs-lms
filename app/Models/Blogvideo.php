<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Blogvideo extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;



    protected $table = 'blogvideo';

    function __construct(){
        parent::__construct();
    }

    public function blog()
    {
        return $this->belongsTo('App\Models\Blog');
    }

}
