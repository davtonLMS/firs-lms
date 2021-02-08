<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Email_notification_user extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;



    protected $table = 'email_notification_user';

    function __construct(){
        parent::__construct();
    }


}
