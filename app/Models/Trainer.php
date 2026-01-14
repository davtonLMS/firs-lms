<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;
    protected $table = 'trainers';
    protected $fillable = [
        'company_id',
        'name',
        'job_title',
        'expertise',
        'bio',
        'email',
        'phone',
        'linkedin',
        'facebook',
        'photo'
    ];
    function __construct()
    {
        parent::__construct();
    }
}
