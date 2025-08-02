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
        Schema::table('contest', function(Blueprint $table) {
            $table->dropColumn('date_of_the');
            $table->date('date_of');
            $table->date('date_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contest', function(Blueprint $table){
            $table->dropColumn('date_of');
            $table->dropColumn('date_to');
        });
    }
};
