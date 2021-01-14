<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Course_view extends Model implements Auditable {

    use \OwenIt\Auditing\Auditable;

    protected $table = 'course_view';

    use HasFactory;
}
