<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLearningPathCourseUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('learning_path_course_user', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('learning_path_id');
            $table->integer('learning_path_level_id');
            $table->integer('course_id');
            $table->integer('user_id');
            $table->integer('status_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('learning_path_course_user');
    }
}
