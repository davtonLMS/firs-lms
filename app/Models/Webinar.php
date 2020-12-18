<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Webinar extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'webinar';

    function __construct(){
        parent::__construct();
    }

    public function medium()
    {
        return $this->belongsTo('App\Models\Category','category_id');
    }


}
