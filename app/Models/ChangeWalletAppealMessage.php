<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTime;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $change_wallet_appeal_id
 * @property int $user_id
 * @property User $user
 * @property string $message
 * @property bool $is_read
 * @property bool $admin_read
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class ChangeWalletAppealMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'change_wallet_appeal_id',
        'user_id',
        'message',
        'is_read',
        'admin_read'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The relations to eager load on every query.
     *
     * @var string[]
     */
    protected $with = ['user'];

    /**
     * Return a user relation.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ChangeWalletAppealMessageFile::class, 'message_id', 'id');
    }
}
