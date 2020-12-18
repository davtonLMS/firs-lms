<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Course_request extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_request';

    function __construct(){
        parent::__construct();
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }


}
