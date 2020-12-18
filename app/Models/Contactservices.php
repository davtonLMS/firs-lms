<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Contactservices extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'contactservices';

    function __construct(){
        parent::__construct();
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

}
