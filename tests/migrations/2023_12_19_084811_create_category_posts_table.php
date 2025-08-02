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
        Schema::create('category_posts', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('category_id')->index('category_posts_category_id_foreign');
            $table->unsignedBigInteger('post_id')->index('category_posts_post_id_foreign');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('category_posts');
    }
};
