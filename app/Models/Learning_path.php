<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;
class Learning_path extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'learning_path';

    function __construct(){
        parent::__construct();
    }

    public function levels()
    {
        return $this->hasMany('App\Models\Learning_path_level', 'learning_path_id', 'id');
    }

}
