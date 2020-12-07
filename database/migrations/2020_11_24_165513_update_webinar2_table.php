<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWebinar2Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('webinar', function (Blueprint $table) {
            $table->renameColumn('time','start_time');
            $table->string('end_time')->after('date');
            $table->string('speaker')->after('image')->nullable();
            $table->string('speaker_bio')->after('image')->nullable();
            $table->text('tags')->after('link')->nullable();
            $table->text('start_url')->after('link')->nullable();
            $table->string('join_url')->after('link')->nullable();
            $table->string('registration_url')->after('link')->nullable();
            $table->text('response')->nullable();
            $table->text('link')->change();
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
