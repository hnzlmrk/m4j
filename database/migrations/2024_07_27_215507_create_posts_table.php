<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('author_id');
            $table->integer('journalist_link_id');
            $table->integer('wp_post_id');
            $table->integer('is_new')->default(1);
            $table->integer('is_error')->default(0);
            $table->string('title', 100)->index();
            $table->string('excerpt', 255)->index();
            $table->text('keywords')->index();
            $table->string('description', 255)->index();
            $table->text('content')->index();
            $table->text('categories')->index();
            $table->string('image', 255)->nullable();
            $table->string('video', 255)->nullable();
            $table->string('audio', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
