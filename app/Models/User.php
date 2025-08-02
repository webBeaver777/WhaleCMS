<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $account
 * @property string $classic
 * @property Carbon $email_verified_at
 * @property string $password
 * @property string $two_factor_secret
 * @property string $two_factor_recovery_codes
 * @property Carbon $two_factor_confirmed_at
 * @property string $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $avatar
 * @property string $parent
 * @method static find(mixed $user_id)
 */
class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $with = [
        'tickets',
        'feedbacks',
    ];

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) {
            return config('avatar.default_avatar');
        }
        return config('avatar.storage_url') . '/' . $this->avatar;
    }

    public function settings()
    {
        return $this->hasOne(UserSetting::class)->withDefault([
            'verification' => [
                'name' => null,
                'surname' => null,
                'img' => null,
            ],
        ]);
    }

    public function updateAvatar(string $avatar): self
    {
        $this->avatar = $avatar;
        $this->save();

        return $this;
    }

    public function profilePicture()
    {
        if ($this->avatar) {
            return config('avatar.storage_url') . '/' . $this->avatar;
        }

        return null;
    }

    public function role()
    {
        return $this->belongsTo(UserRole::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function isVerified(): bool
    {
        return isset($this->verification_name)
            && isset($this->verification_surname)
            && isset($this->verification_img);
    }

    public function verificationImg(): Attribute
    {
        $img = null;

        if (isset($this->settings->verification['img'])) {
            $img = str_replace('do/', '', $this->settings->verification['img']);
        }

        return Attribute::make(
            get: fn() => $img,
        );
    }

    public function verificationName(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->settings->verification['name'] ?? null,
        );
    }

    public function verificationSurname(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->settings->verification['surname'] ?? null,
        );
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(UserVerification::class);
    }

    public function getVerificationAttribute()
    {
        return $this->verifications()
            ->orderBy('id', 'DESC')
            ->first();
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(UserFeedback::class);
    }
}
