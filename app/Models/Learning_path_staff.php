<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Learning_path_staff extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'learning_path_staff';

    function __construct(){
        parent::__construct();
    }

    public function learningPath(){
        return $this->belongsTo('App\Models\Learning_path');
    }

    public function learningDuration(){
        return $this->belongsTo('App\Models\Learning_path_duration', 'learning_path_id', 'learning_path_id');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }



}
