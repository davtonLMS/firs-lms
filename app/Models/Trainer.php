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
        'ir_number',
        'years_of_experience_firs',
        'years_of_experience_other',
        'academic_qualification',
        'additional_value_items',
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
