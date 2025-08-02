<?php

namespace Database\Seeders;

use App\Enum\InnerBalance\Status;
use App\Models\ChangeWalletAppeal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChangeWalletAppealSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        $walletAppeals = ChangeWalletAppeal::factory()
            ->count(50)
            ->create();

//        $statuses = [
//            null,
//            Status::Blocked,
//            Status::Verification,
//            Status::Waiting,
//            Status::InWork,
//        ];
//
//        $wallets->map(function ($wallet) use ($statuses) {
//            foreach (array_slice($statuses, 0, random_int(0, 4)) as $status) {
//                if (isset($status)) {
//                    $wallet->setStatus($status);
//                }
//            }
//        });
    }
}
