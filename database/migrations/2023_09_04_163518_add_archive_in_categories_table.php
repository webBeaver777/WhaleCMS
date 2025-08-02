<?php

use App\Models\Category;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Category::create([
            'name'      => 'Archive',
            'name_ru'   => 'Архив',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Category::where([
            'name'      => 'Archive',
            'name_ru'   => 'Архив',
        ])
            ->delete();
    }
};
