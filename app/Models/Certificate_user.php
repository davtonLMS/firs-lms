<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Certificate_user extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'certificate_user';

    function __construct(){
        parent::__construct();
    }

    public function certificate()
    {
        return $this->belongsTo('App\Models\Certificate');
    }

    public function course()
    {
        return $this->belongsTo('App\Models\Course');
    }
    public function training()
    {
        return $this->belongsTo('App\Models\Training', 'training_id');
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
