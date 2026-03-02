<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDirectReportsTable extends Migration
{
    /**
     * Run the migrations.
     * Stores direct reports (from NRS) per manager; direct_report_user_id must exist in users (matched by email).
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_direct_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Manager (user who has direct reports)');
            $table->unsignedBigInteger('direct_report_user_id')->comment('User ID of the direct report (matched by email from NRS)');
            $table->timestamps();

            $table->unique(['user_id', 'direct_report_user_id']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('direct_report_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_direct_reports');
    }
}
