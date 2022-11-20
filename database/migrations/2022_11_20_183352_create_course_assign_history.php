<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('course_assign_history', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('course_id');
            $table->integer('staff_count');
            $table->string('section');
            $table->string('duration_start');
            $table->string('duration_end');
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
        Schema::dropIfExists('course_assign_history');
    }
};
