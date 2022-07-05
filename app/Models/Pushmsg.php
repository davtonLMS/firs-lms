<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Pushmsg extends Model implements Auditable{

    use \OwenIt\Auditing\Auditable;

    function __construct(){
        parent::__construct();
    }

    protected $table = 'pushmsg';

    public function company()
    {
        return $this->belongsTo('App\Models\Company','company_id');
    }

    protected static function boot()
    {
        parent::boot();
    }

}
