<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DateTime;

/**
 * @property int $id
 * @property int $message_id
 * @property string $file
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class ChangeWalletAppealMessageFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'message_id',
        'file'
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
}
