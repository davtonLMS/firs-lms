<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transaction', function (Blueprint $table) {
            $table->integer('company_id')->after('id')->nullable();
            $table->integer('subscription_id')->after('company_id')->nullable();
            $table->integer('plan_id')->after('subscription_id')->nullable();
            $table->integer('staff_count')->after('subscription_id')->nullable();
            $table->string('frequency')->after('amount')->nullable();
            $table->string('callback')->after('description')->nullable();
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
