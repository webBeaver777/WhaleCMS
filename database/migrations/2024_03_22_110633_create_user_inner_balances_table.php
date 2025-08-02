<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\UserInnerBalance;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table name.
     */
    private string $table;
    private string $user_table;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->table = (new UserInnerBalance())->getTable();
        $this->user_table = (new User())->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned();
            $table->string('hash')->nullable();
            $table->boolean('blocked')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')
                ->on($this->user_table)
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
