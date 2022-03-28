<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadStaff extends Model{

    function __construct(){
        parent::__construct();
    }

    protected $table = 'uploadstaff';

    public function company()
    {
        return $this->belongsTo('App\Models\Company','company_id');
    }

}
