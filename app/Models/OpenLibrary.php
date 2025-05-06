<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpenLibrary extends Model
{
    use HasFactory;
    protected $table = 'open_libraries';

    function __construct(){
        parent::__construct();
    }

    public function category()
    {
        return$this->belongsTo('App\Models\Category');
    }
}
