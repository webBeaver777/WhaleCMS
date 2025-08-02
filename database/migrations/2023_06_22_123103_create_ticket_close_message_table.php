<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_close_message', function (Blueprint $table) {
            $table->id();
            $table->string('language');
            $table->string('message');
        });

        DB::table('ticket_close_message')->insert([
            [
                'language' => 'en',
                'message' => 'Hello, we did not receive a response from you within 30 days, so your dialogue has been closed. If you have any further questions, you can always start a new dialogue. Thank you.'
            ],
            [
                'language' => 'ru',
                'message' => 'Здравствуйте, мы от вас не получили ответа в течение 30 дней, поэтому ваш диалог закрыт. Если у вас остались вопросы, ты вы всегда можете открыть новый диалог. Спасибо.'
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_close_message');
    }
};
