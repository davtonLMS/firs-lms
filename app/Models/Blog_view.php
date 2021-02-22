<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Blog_view extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'blog_view';

    function __construct(){
        parent::__construct();
    }

}
