<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('name_ru')->nullable()->change();
            $table->text('body_ru')->nullable()->change();
            $table->string('img_ru')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('name_ru')->nullable(false)->change();
            $table->text('body_ru')->nullable(false)->change();
            $table->string('img_ru')->nullable(false)->change();
        });
    }
};
