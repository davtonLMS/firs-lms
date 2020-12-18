<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Course_assignment_type extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;


    use LogsActivity;
    protected $table = 'course_assignment_type';

    function __construct(){
        parent::__construct();
    }

    public static function getId($slug){
        return DB::table('course_assignment_type')->where('slug',$slug)->pluck('id')->first();
    }

}
