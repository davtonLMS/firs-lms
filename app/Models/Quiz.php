<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Quiz extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'quiz';

    function __construct(){
        parent::__construct();
    }

    public function questions(){
        return $this->hasMany("App\Models\Question","quiz_id");
    }


    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

}
