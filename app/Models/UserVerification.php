<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static whereVerificationId($verification_id)
 * @method static find($user_id)
 * @property mixed $status
 * @property mixed $verified
 */
class UserVerification extends Model
{
    use HasFactory;

    public $fillable = [
        'applicant_id',
        'verification_id',
        'form_token',
        'status',
        'verified',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatus(): string
    {
        $progressStatus = match($this->status) {
            'unused' => 'Sent',
            'pending' =>  'In progress',
            'completed' => 'Completed',
        };

        if($this->status === 'completed') {
            $progressStatus = match ($this->verified) {
                0 => 'Declined',
                1 => 'Success',
            };
        }

        return $progressStatus;
    }
}
