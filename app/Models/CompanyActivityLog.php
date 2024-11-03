<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyActivityLog extends Model
{
    protected $table = 'company_activity_logs';
    use HasFactory;

    protected $fillable = [
        'company_id',
        'action',
        'description',
    ];

    public function company()
    {
        return $this->hasMany(Company::class,'id', 'company_id');
    }
}
