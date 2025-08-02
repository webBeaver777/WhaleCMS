<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\ChangeWalletAppeal;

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
        $this->table = (new ChangeWalletAppeal())->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();

            $table->bigInteger('wallet_id')->unsigned();
            $table->bigInteger('admin_id')->unsigned()->nullable();
            $table->enum('status', [
                ChangeWalletAppeal::STATUS_NEW,
                ChangeWalletAppeal::STATUS_IN_PROGRESS,
                ChangeWalletAppeal::STATUS_ACCEPTED,
                ChangeWalletAppeal::STATUS_REJECTED
            ])->default('new');
            $table->string('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('wallet_id')->references('id')
                ->on('change_wallets')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('admin_id')->references('id')->on('admins');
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
