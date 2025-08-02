<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messenger_messages', function (Blueprint $table) {
            $table->id();
            $table->string('to_id');
            $table->string('from_id');
            $table->integer('content_id');
            $table->timestamps();
        });

        Schema::create('messenger_contents', function (Blueprint $table) {
            $table->id();
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('messenger_room', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('user_ids');
            $table->string('type'); //single or group
            $table->string('creator_id')->nullable();
            $table->string('img')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messenger_contents');
        Schema::dropIfExists('messenger_room');
        Schema::dropIfExists('messenger_messages');
    }
};
