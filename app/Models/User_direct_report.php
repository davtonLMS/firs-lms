<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class User_direct_report extends Model
{
    protected $table = 'user_direct_reports';

    protected $fillable = [
        'user_id',
        'direct_report_user_id',
    ];

    /**
     * Manager (user who has direct reports).
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The direct report (staff who reports to the manager).
     */
    public function directReportUser()
    {
        return $this->belongsTo(User::class, 'direct_report_user_id');
    }
}
