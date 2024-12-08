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
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('recurring')->nullable()->change();
            $table->string('frequency')->nullable()->change();
            $table->integer('instructor')->nullable()->change();
            $table->integer('extra_material_link')->nullable()->change();
            $table->integer('location')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('recurring')->nullable(false)->change();
            $table->string('frequency')->nullable(false)->change();
            $table->integer('instructor')->nullable(false)->change();
            $table->integer('extra_material_link')->nullable(false)->change();
            $table->integer('location')->nullable(false)->change();
        });
    }
};
