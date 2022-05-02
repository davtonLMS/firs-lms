<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;


class Course_division extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_division';

    function __construct(){
        parent::__construct();
    }

    public function division()
    {
        return $this->belongsTo('App\Models\Division');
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
