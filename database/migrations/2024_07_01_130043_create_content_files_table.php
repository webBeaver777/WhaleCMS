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
        Schema::create('content_files', function (Blueprint $table) {
            $table->id();
            $table->enum('section', ['tactile', 'uniteverse', 'forcecoin', 'royalty', 'whitepaper']);
            $table->uuid('key');
            $table->boolean('is_default')->default(false);
            $table->string('path');
            $table->string('filename');
            $table->decimal('filesize', 16, 2);
            $table->string('mime');
            $table->enum('locale', ['en', 'ru', 'cn', 'hi', 'vi', 'es', 'id', 'fr', 'ko', 'jp'])->default('en');
            $table->timestamps();

            $table->unique(['section', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_files');
    }
};
