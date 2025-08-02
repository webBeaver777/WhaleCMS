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
        Schema::create('video_testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('creator_id');
            $table->string('person_name');
            $table->integer('rating')->default(0);
            $table->string('video_link');
            $table->boolean('priority')->default(false);
            $table->string('image_desktop');
            $table->string('image_mobile');
            $table->timestamps();

            $table->foreign('creator_id')->references('id')->on('admins');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_testimonials');
    }
};
