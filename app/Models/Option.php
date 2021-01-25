<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Option extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'option';

    function __construct(){
        parent::__construct();
    }

    public function question(){
        return $this->belongsTo('App\Models\Question');
    }

}
