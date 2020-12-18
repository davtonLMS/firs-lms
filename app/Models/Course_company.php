<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Course_company extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;


    use LogsActivity;


    protected $table = 'course_company';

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


}
