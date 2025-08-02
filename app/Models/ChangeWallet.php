<?php

namespace App\Models;

use App\Casts\ChangeWalletNumber;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enum\InnerBalance\Status;

/**
 * @property mixed $new_account
 * @property mixed $number
 * @property mixed $inner_balance
 * @property mixed $verification
 * @property mixed $status
 * @property mixed $user
 * @property mixed $created_at
 * @property mixed $id
 * @property mixed $statuses
 */
class ChangeWallet extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $casts = [
        'number' => ChangeWalletNumber::class,
    ];

    protected $appends = [
        'number',
    ];

    protected $with = [
        'user',
        'statuses',
        'inner_balance_history',
        'verification',
        'verifications',
    ];

    public function statuses(): HasMany
    {
        return $this->hasMany(ChangeWalletStatus::class, 'wallet_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verification(): BelongsTo
    {
        return $this->belongsTo(UserVerification::class, 'user_id', 'user_id');
    }

    public function verifications(): hasMany
    {
        return $this->hasMany(UserVerification::class, 'user_id', 'user_id');
    }

    public function inner_balance_history(): HasMany
    {
        return $this->hasMany(UserInnerBalance::class, 'user_id', 'user_id');
    }

    public function appeals(): HasMany
    {
        return $this->hasMany(ChangeWalletAppeal::class, 'wallet_id', 'id');
    }

    public function activeAppeal()
    {
        return $this->appeals()->whereIn('status', [ChangeWalletAppeal::STATUS_NEW, ChangeWalletAppeal::STATUS_IN_PROGRESS])->first();
    }

    public function getInnerBalanceAttribute()
    {
        return $this->inner_balance_history()
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function getStatusAttribute()
    {
        return $this->statuses()
            ->orderBy('sort_order', 'DESC')
            ->first();
    }

    public function setStatus(Status $status): void
    {
        $this->statuses()->updateOrCreate([
            'name' => $status->value,
            'sort_order' => $status->getStatusOrder(),
        ]);
    }
}
