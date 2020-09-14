<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCompanyStaff2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_staff', function (Blueprint $table) {
            $table->string('staffid')->after('user_id')->nullable();
            $table->string('staffphone')->after('staffid')->nullable();
            $table->string('stafflevel')->after('staffphone')->nullable();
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
