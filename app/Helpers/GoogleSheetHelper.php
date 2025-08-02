<?php

namespace App\Helpers;

use App\Enum\InnerBalance\Status;
use App\Models\ChangeWalletStatus;
use Revolution\Google\Sheets\Facades\Sheets;

class GoogleSheetHelper
{
    public static function confirmChangeWallet($wallet): void
    {
        $spreadsheetId = env('GOOGLE_SHEET_ID');

        if (empty($spreadsheetId)) {
            return;
        }

        if (! self::validateWallet($wallet)) {
            return;
        }

        $spreadsheet = Sheets::spreadsheet($spreadsheetId)->sheet('Sheet1');

        $spreadsheet->append([[
            'datetime' => $wallet->status->created_at->format('Y-m-d H:i:s'),
            'account' => $wallet->user->account,
            'new_account' => $wallet->new_account,
            'name' => $wallet->user->name,
        ]]);
    }

    public static function rejectChangeWallet($wallet): void
    {
        $spreadsheetId = env('GOOGLE_SHEET_ID');

        if (empty($spreadsheetId)) {
            return;
        }

        if (! self::validateWallet($wallet)) {
            return;
        }

        $spreadsheet = Sheets::spreadsheet($spreadsheetId)->sheet('Sheet2');

        $spreadsheet->append([[
            'datetime' => $wallet->status->created_at->format('Y-m-d H:i:s'),
            'account' => $wallet->user->account,
            'name' => $wallet->user->name,
        ]]);
    }

    public static function approveAppeal($walletAppeal): void
    {
        $spreadsheetId = env('GOOGLE_SHEET_ID');

        if (empty($spreadsheetId)) {
            return;
        }

        if (! self::validateAppeal($walletAppeal)) {
            return;
        }

        $spreadsheet = Sheets::spreadsheet($spreadsheetId)->sheet('Sheet2');

        $spreadsheet->append([[
            'datetime' => $walletAppeal->updated_at->format('Y-m-d H:i:s'),
            'account' => $walletAppeal->wallet->user->account,
            'name' => $walletAppeal->wallet->user->name,
        ]]);
    }

    private static function validateWallet($wallet): bool
    {
        return
            $wallet->status instanceof ChangeWalletStatus
            && in_array($wallet->status->name, [
                Status::Confirmed->value,
                Status::Rejected->value,
            ], true);
    }

    private static function validateAppeal($walletAppeal): bool
    {
        return $walletAppeal->status === 'accepted';
    }
}
