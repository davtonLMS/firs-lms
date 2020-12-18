<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Status extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'status';

    function __construct(){
        parent::__construct();
    }

    public static function getValue($key){
        return DB::table('setting')->where('key',$key)->pluck('value')->first();
    }

    public static function getId($slug,$group=null){
        if(is_null($group))
            return DB::table('status')->where('slug',$slug)->pluck('id')->first();
        else
            return DB::table('status')->where('slug',$slug)->where('group',$group)->pluck('id')->first();
    }

}
