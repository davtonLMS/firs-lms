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
        Schema::table('training_calender_staff', function (Blueprint $table) {
            $table->integer('training_id')->after('user_id');
            $table->integer('attendance')->default(0)->after('training_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('training_calender_staff', function (Blueprint $table) {
            $table->dropColumn(['training_id', 'attendance']);
        });
    }
};
