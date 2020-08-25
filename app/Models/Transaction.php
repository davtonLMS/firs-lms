<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaction extends Model  {


    protected $table = 'transaction';

    function __construct(){
    }

}
