<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post_like extends Model
{
    use HasFactory;

    protected $table = 'post_like';

    public function post(){
        return $this->belongsTo('App\Models\Post');
    }

}
