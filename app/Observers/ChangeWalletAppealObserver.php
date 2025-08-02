<?php

namespace App\Observers;

use App\Helpers\GoogleSheetHelper;
use App\Models\ChangeWalletAppeal;

class ChangeWalletAppealObserver
{
    public function updated(ChangeWalletAppeal $model): void
    {
        if ($model->isDirty('status') && $model->status === $model::STATUS_ACCEPTED) {
            GoogleSheetHelper::approveAppeal($model);
        }
    }
}
