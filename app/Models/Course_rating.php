<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Course_rating extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_rating';

    function __construct(){
        parent::__construct();
    }


}
