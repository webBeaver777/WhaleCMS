<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table): void {
            $table->id();
            $table->integer('views')->default(0);
            $table->tinyInteger('is_favorite')->default(0)->index();
            $table->string('name')->index('name');
            $table->string('img');
            $table->text('body');
            $table->timestamps();
            $table->string('name_ru');
            $table->text('body_ru');
            $table->string('img_ru')->nullable();
            $table->date('date_event')->nullable();
            $table->boolean('is_archive')->default(0);
            $table->enum('type', ['news', 'events']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
