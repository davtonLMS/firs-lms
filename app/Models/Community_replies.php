<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

/**
 */
class Community_replies extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'community_replies';

    function __construct(){
        parent::__construct();
    }

    public function community()
    {
        return $this->belongsTo('App\Models\Community');
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }


    public function likes()
    {
        return $this->hasMany('App\Models\Community_likes');
    }

    public function subReplies()
    {
        return $this->hasMany('App\Models\Reply');
    }




}
