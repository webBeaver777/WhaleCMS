<?php

declare(strict_types=1);

use App\Models\ChangeWalletAppealMessageFile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table name.
     */
    private string $table;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->table = (new ChangeWalletAppealMessageFile())->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('message_id');
            $table->string('file');
            $table->timestamps();

            $table->foreign('message_id')
                ->references('id')
                ->on('change_wallet_appeal_messages')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->table);
    }
};
