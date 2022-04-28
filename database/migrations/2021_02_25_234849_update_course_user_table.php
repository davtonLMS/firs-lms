<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCourseUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('course_user', function (Blueprint $table) {
            $table->date('assigned_date')->after('course_assignment_type_id')->nullable();
            $table->date('start_date')->after('assigned_date')->nullable();
            $table->date('completed_date')->after('start_date')->nullable();
            $table->integer('progress_bar')->after('completed_date')->nullable();
            $table->integer('course_user_id')->after('course_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
