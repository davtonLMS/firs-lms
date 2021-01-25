<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Question extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;


    protected $table = 'question';

    function __construct(){
        parent::__construct();
    }

    public function quiz(){
        return $this->belongsTo('App\Models\Quiz');
    }

    public function option($option_key){
        return $this->hasOne('App\Models\Option','question_id')->where('key',$option_key)->first();
    }

    public function answer(){
        return $this->belongsTo('App\Models\Option','option_id');
    }

}
