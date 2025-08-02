<?php

namespace App\Observers;

use App\Enum\InnerBalance\Status;
use App\Helpers\GoogleSheetHelper;
use App\Models\ChangeWalletStatus;
use App\Services\ChangeWalletService;

class ChangeWalletStatusObserver
{
    public function __construct(
        private readonly ChangeWalletService $service
    ) {
    }

    public function created(ChangeWalletStatus $model): void
    {
        if ($model->name === Status::Done->value) {

            try {
                $this->service->pushNotification($model);
            } catch (\Exception $e) {
                // echo $e->getMessage();
            }

        }

        if ($model->name === Status::Confirmed->value) {
            GoogleSheetHelper::confirmChangeWallet($model->wallet);
        }

        if ($model->name === Status::Rejected->value) {
            GoogleSheetHelper::rejectChangeWallet($model->wallet);
        }

    }
}
