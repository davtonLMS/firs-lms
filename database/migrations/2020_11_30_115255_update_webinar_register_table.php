<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWebinarRegisterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('webinar_register', function (Blueprint $table) {
            $table->string('firstname')->after('user_id')->nullable();
            $table->string('lastname')->after('firstname')->nullable();
            $table->string('email')->after('lastname')->nullable();
            $table->string('registered_date')->after('email')->nullable();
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
