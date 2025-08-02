<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // change id 1 to 2
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign('posts_category_id_foreign');
        });

        DB::table('categories')->where('id', 1)->update(['id' => 5]);
        DB::table('categories')->where('id', 2)->update([
            'id' => 1
        ]);
        DB::table('categories')->where('id', 5)->update(['id' => 2]);

        DB::table('posts')->where('category_id', 1)->update(['category_id' => 5]);
        DB::table('posts')->where('category_id', 2)->update(['category_id' => 1]);
        DB::table('posts')->where('category_id', 5)->update(['category_id' => 2]);
        DB::table('categories')->where('name', 'Academy')->update([
            'name' => 'News Portal',
        ]);
    }

    public function down(): void
    {
        //
    }
};
