<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

/**
 */
class Community extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'community';

    function __construct(){
        parent::__construct();
    }


    public function images()
    {
        return $this->hasMany('App\Models\Community_images');
    }


    public function user()
    {
        return $this->belongsTo('App\User');
    }


    public function likes()
    {
        return $this->hasMany('App\Models\Like','community_id');
    }

    public function replies()
    {
        return $this->hasMany('App\Models\Community_replies');
    }

    public function subReplies()
    {
        return $this->hasMany('App\Models\Reply');
    }


}
