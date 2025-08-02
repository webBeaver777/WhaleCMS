<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property mixed $blocked
 * @property mixed $created_at
 */
class UserInnerBalance extends Model
{
    use HasFactory;

    public $fillable = [
        'hash',
        'blocked'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function change_wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'user_id', 'user_id');
    }

    public function getStatus(): string
    {
        return sprintf('%s (%s)', match ($this->blocked) {
            0 => 'Unblocked',
            1 => 'Blocked',
        }, $this->created_at->format('d.m.Y H:i'));
    }
}
