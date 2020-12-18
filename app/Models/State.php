<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class State extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'state';

    function __construct(){
        parent::__construct();
    }
}
