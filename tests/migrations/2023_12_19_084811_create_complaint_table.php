<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaint', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reason_for_complaint');
            $table->unsignedBigInteger('sender_id')->index('complaint_sender_id_foreign');
            $table->unsignedBigInteger('defendant_id')->index('complaint_defendant_id_foreign');
            $table->enum('status', ['new', 'resolute', 'declined']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('complaint');
    }
};
