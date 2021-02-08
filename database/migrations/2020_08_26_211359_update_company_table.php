<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company', function (Blueprint $table) {
            $table->string('color')->after('domain');
            $table->string('logo')->after('color');
            $table->string('design')->after('logo');
            $table->string('headline')->after('design');
            $table->string('body')->after('headline');
            $table->integer('certificate')->after('body');
            $table->integer('employee_count')->after('certificate');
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
