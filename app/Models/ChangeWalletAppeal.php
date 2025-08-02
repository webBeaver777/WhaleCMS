<?php

namespace App\Models;

use App\Casts\ChangeWalletNumber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property mixed $wallet
 * @property mixed $status
 */
class ChangeWalletAppeal extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'change_wallet_appeals';

    protected $fillable = [
        'wallet_id',
        'status',
        'description',
    ];

    protected $casts = [
        'number' => ChangeWalletNumber::class,
    ];

    protected $appends = [
        'number',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(ChangeWallet::class, 'wallet_id')->withTrashed();
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id')->first();
    }

    public function getUserAttribute()
    {
        return $this->wallet->user;
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChangeWalletAppealMessage::class);
    }
}
