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
        Schema::create('tickets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('admin_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('topic_id')->nullable()->index();
            $table->string('custom_topic')->nullable();
            $table->unsignedBigInteger('status_id')->index();
            $table->string('email')->nullable();
            $table->date('incident_date')->nullable();
            $table->timestamps();
            $table->integer('unread_count')->default(0)->index();
            $table->tinyInteger('allow_feedback')->default(0);
            $table->text('feedback')->nullable();
            $table->smallInteger('rank')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};
