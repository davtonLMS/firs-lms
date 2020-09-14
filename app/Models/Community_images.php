<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 */
class Community_images extends Model
{


    protected $table = 'community_images';

    public function community()
    {
        return $this->belongsTo('App\Models\Community');
    }


}
