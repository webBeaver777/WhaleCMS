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
        Schema::create('faqs', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('faq_category_id')->index('faqs_faq_category_id_foreign');
            $table->text('title_ru')->nullable();
            $table->text('content_ru')->nullable();
            $table->text('title_en')->nullable();
            $table->text('content_en')->nullable();
            $table->text('title_ch')->nullable();
            $table->text('content_ch')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
