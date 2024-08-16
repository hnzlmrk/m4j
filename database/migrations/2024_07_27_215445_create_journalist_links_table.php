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
        Schema::create('journalist_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journalist_id')->constrained()->onDelete('cascade');
            $table->string('url', 255)->index();
            $table->boolean('is_new');
            $table->boolean('is_error')->default(0);
            $table->foreignId('post_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title', 100)->index();
            $table->text('keywords')->nullable()->index();
            $table->string('description', 255)->nullable()->index();
            $table->string('html', 255)->nullable()->index();
            $table->string('plaintext', 255)->nullable()->index();
            $table->string('image', 255)->nullable()->index();
            $table->string('audio', 255)->nullable()->index();
            $table->string('video', 255)->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journalist_links');
    }
};
