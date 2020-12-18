<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Activitylog\Traits\LogsActivity;

class Card extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;


    use LogsActivity;

    protected $table = 'card';

    function __construct(){
        parent::__construct();
    }

    public function user(){
        return $this->belongsTo('App\User');
    }
}
