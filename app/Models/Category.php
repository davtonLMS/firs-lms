<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Category extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;



    protected $table = 'category';

    function __construct(){
        parent::__construct();
    }


    public static function getId($slug, $group=null){
        if(is_null($group))
        {
            $record = DB::table('category')
                ->where('slug',$slug)
                ->pluck('id')
                ->first();
        } else {
            $record = DB::table('category')
                ->where('slug',$slug)
                ->where('group',$group)
                ->pluck('id')
                ->first();
        }
        return $record;
    }

}
