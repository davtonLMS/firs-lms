<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 */
class Community_replies extends Model
{


    protected $table = 'community_replies';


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
