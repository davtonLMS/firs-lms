<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Emailcontent extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'emailcontent';

    function __construct(){
        parent::__construct();
    }

    public static function getContent($slug)
    {
        return DB::table('emailcontent')->where('slug',$slug)->pluck('content')->first();
    }


}
