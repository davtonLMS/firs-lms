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
            $table->integer('certificate_sent')->default(0)->after('attendance');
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
            $table->dropColumn(['certificate_sent']);
        });
    }
};
