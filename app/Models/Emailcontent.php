<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Emailcontent extends Model  {


    protected $table = 'emailcontent';

    function __construct(){
    }

    public static function getContent($slug)
    {
        return DB::table('emailcontent')->where('slug',$slug)->pluck('content')->first();
    }


}
