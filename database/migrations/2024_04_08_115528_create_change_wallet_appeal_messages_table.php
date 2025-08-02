<?php

declare(strict_types=1);

use App\Models\ChangeWalletAppealMessage;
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
        $this->table = (new ChangeWalletAppealMessage())->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('change_wallet_appeal_id');
            $table->unsignedBigInteger('user_id');
            $table->text('message')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('admin_read')->default(false);
            $table->timestamps();

            $table->foreign('change_wallet_appeal_id')->references('id')
                ->on('change_wallet_appeals')
                ->onUpdate('cascade')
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
