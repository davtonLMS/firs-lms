<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('post', function (Blueprint $table) {
            $table->id();
            $table->string('raw_jqcid');
            $table->string('parent_jqcid');
            $table->string('raw_created');
            $table->integer('course_id')->nullable();
            $table->integer('module_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('parent_id')->nullable();
            $table->string('pings')->nullable();
            $table->string('file_url')->nullable();
            $table->string('mime')->nullable();
            $table->string('upvote')->nullable();
            $table->string('text')->nullable();
            $table->string('content')->nullable();
            $table->integer('status')->nullable();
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
        Schema::dropIfExists('posts');
    }
}
