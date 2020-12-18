<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;
class Learning_path_course extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'learning_path_course';

    function __construct(){
        parent::__construct();
    }

    public function learningPath()
    {
        return $this->belongsTo('App\Models\Learning_path');
    }

    public function learningPathLevel()
    {
        return $this->belongsTo('App\Models\Learning_path_level');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }



}
