<?php

namespace Database\Factories;

use App\Models\ChangeWalletAppeal;
use App\Models\ChangeWallet;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChangeWalletAppealFactory extends Factory
{
    protected $model = ChangeWalletAppeal::class;

    public function definition(): array
    {
        $statuses = [
            'new',
            'in_progress',
            'accepted',
            'rejected',
        ];

        return [
            'wallet_id' => ChangeWallet::all()->random()->id,
            'status' => $statuses[array_rand($statuses)],
        ];
    }
}
