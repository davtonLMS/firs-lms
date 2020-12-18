<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Role extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'role';

    function __construct(){
        parent::__construct();
    }

    public function users(){
        return $this->hasMany('App\User');
    }

    public static function getId($slug){
        return DB::table('role')->where('slug',$slug)->pluck('id')->first();
    }


}
