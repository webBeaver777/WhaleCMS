<?php

use App\Models\Complaint;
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
        Schema::create('complaint', function (Blueprint $table) {
            $table->id();
            $table->string('reason_for_complaint');
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('defendant_id');
            $table->enum('status', [Complaint::STATUS_NEW, Complaint::STATUS_RESOLUTE, Complaint::STATUS_DECLINED]);
            $table->timestamps();

            $table->foreign('sender_id')->references('id')->on('users');
            $table->foreign('defendant_id')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaint');
    }
};
