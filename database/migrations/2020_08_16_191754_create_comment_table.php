<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('comment', function (Blueprint $table) {
            $table->id();
            $table->string('raw_jqcid')->nullable();
            $table->string('parent_jqcid')->nullable();
            $table->string('raw_created')->nullable();
            $table->string('blog_id');
            $table->string('user_id');
            $table->string('content');
            $table->string('parent_id')->nullable();
            $table->string('pings')->nullable();
            $table->string('file_url')->nullable();
            $table->string('mime')->nullable();
            $table->string('upvote')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comment');
    }
}
