<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Quiz_option extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'quiz_option';

    function __construct(){
        parent::__construct();
    }

    public function quiz(){
        return $this->belongsTo('App\Models\Quiz');
    }

}
