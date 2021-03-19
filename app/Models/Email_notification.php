<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Email_notification extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;



    protected $table = 'email_notification';

    function __construct(){
        parent::__construct();
    }

    public static function getId($slug){
        return DB::table('email_notification')->where('slug',$slug)->pluck('id')->first();
    }


}
