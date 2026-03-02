<?php

namespace App;

use App\Models\Group_staff;
use App\Models\User_direct_report;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['fullname'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role()
    {
        return $this->belongsTo('App\Models\Role', 'role_id');
    }

    public function status()
    {
        return $this->belongsTo('App\Models\Status', 'status_id');
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function department()
    {
        return $this->belongsTo('App\Models\Department');
    }

    public function division()
    {
        return $this->belongsTo('App\Models\Division');
    }

    public function subsidiary()
    {
        return $this->belongsTo('App\Models\Subsidiary');
    }

    public function gender()
    {
        return $this->belongsTo('App\Models\Gender');
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    public function accessPaths()
    {
        return $this->hasMany('App\Models\Access_user', 'user_id');
    }

    public function selfEnrolledCourse()
    {
        return $this->hasMany('App\Models\Course_user', 'user_id')->where('course_assignment_type_id', 6)->count();
    }




    public function getFullnameAttribute()
    {
        return "{$this->firstname} {$this->lastname}";
    }

    public function group(){
        return $this->hasOne(Group_staff::class, 'user_id', 'id');
    }

    /**
     * Pivot records for NRS direct reports (manager -> staff).
     */
    public function directReportLinks()
    {
        return $this->hasMany(User_direct_report::class, 'user_id');
    }

    /**
     * Users who report directly to this user (from NRS).
     */
    public function directReports()
    {
        return $this->hasManyThrough(
            User::class,
            User_direct_report::class,
            'user_id',
            'id',
            'id',
            'direct_report_user_id'
        );
    }

    /**
     * The direct report link where this user is the reportee (who they report to).
     */
    public function reportsToLink()
    {
        return $this->hasOne(User_direct_report::class, 'direct_report_user_id');
    }

    /**
     * Manager user (who this user reports to), if any.
     */
    public function getManagerUserAttribute()
    {
        $link = $this->reportsToLink;
        return $link ? $link->user : null;
    }
}
