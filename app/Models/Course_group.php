<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;
class Course_group extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_group';

    function __construct(){
        parent::__construct();
    }

    public function group()
    {
        return $this->belongsTo('App\Models\Group');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

}
