<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use OwenIt\Auditing\Contracts\Auditable;

class Blog extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'blog';

    function __construct(){
        parent::__construct();
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function videos()
    {
        return $this->hasMany('App\Models\Blogvideo');
    }

    public function views()
    {
        return $this->hasMany('App\Models\Blog_view', 'blog_id');
    }

}
