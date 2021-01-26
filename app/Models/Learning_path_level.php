<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Learning_path_level extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'learning_path_level';

    function __construct(){
        parent::__construct();
    }

    public function courses(){
        return $this->hasMany('App\Models\Learning_path_course','learning_path_level_id');
    }



}
