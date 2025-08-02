<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property mixed $name
 * @property mixed $wallet
 */
class ChangeWalletStatus extends Model
{
    use HasFactory;

    public $fillable = [
        'name',
        'sort_order',
        'reason',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'wallet_id');
    }
}
