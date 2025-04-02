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
        Schema::table('certificate_user', function (Blueprint $table) {
            $table->integer('course_id')->nullable()->change();
            $table->integer('training_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('certificate_user', function (Blueprint $table) {
            $table->integer('course_id')->nullable(false)->change();
            $table->dropColumn('training_id');
        });
    }
};
