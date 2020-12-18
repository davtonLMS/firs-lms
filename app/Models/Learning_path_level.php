<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;
class Learning_path_level extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'learning_path_level';

    function __construct(){
        parent::__construct();
    }



}
