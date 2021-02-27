<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Course_tracker extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_tracker';

    function __construct(){
        parent::__construct();
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

}
