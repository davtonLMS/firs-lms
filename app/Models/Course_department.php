<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Course_department extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_department';

    function __construct(){
        parent::__construct();
    }

    public function department()
    {
        return $this->belongsTo('App\Models\Department');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

}
