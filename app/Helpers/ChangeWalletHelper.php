<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class ChangeWalletHelper
{
    public static function hideWalletSymbols($str): string|null
    {
        $length = strlen($str);

        if ($length <= 10) {
            return $str;
        }

        $firstFive = substr($str, 0, 5);
        $lastFive = substr($str, -5);

        return $firstFive . '...' . $lastFive;
    }

    public static function checkWalletStatus($userId): array | null
    {
        $data = DB::table('change_wallets')
            ->join('change_wallet_statuses', 'change_wallets.id', '=', 'change_wallet_statuses.wallet_id')
            ->where('change_wallets.user_id', $userId)
            ->select(
                'change_wallet_statuses.wallet_id',
                'change_wallet_statuses.name',
                'change_wallet_statuses.created_at'
            )
            ->orderBy('change_wallet_statuses.created_at', 'desc')
            ->latest()
            ->first();

        return [
            'wallet_id' => $data->wallet_id ?? null,
            'status' => $data->name ?? null
        ];
    }
}
