<?php

namespace App\Observers;

use App\Models\ChangeWallet;

class ChangeWalletObserver
{
    public function deleting(ChangeWallet $model)
    {
        if ($model->appeals()->exists()) {
            $model->appeals()->delete();
        }
    }
}
