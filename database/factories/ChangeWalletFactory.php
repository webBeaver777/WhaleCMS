<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\ChangeWallet;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChangeWalletFactory extends Factory
{
    protected $model = ChangeWallet::class;

    public function definition(): array
    {
        return [
            'user_id' => User::take(10000)->get()->random()->id,
        ];
    }
}
