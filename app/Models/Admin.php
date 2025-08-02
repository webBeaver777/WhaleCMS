<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $name
 * @property string $account
 * @property string $email
 * @property Carbon $email_verified_at
 * @property string $password
 * @property string $avatar
 * @property string $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int $user_role_id
 *
 * RELATIONS PROPERTY
 * @property-read UserRole $userRole
 */
class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'account',
        'email',
        'password',
        'avatar',
        'email_verified_at',
        'user_role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    /**
     * Relate to folders
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function folders()
    {
        return $this->hasMany(Folder::class, 'user_id', 'id');
    }

    public function userRole(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'user_role_id', 'id');
    }

    public function getUserRole(): UserRole
    {
        return $this->userRole;
    }

    public function profilePicture()
    {
        if ($this->avatar) {
            return env('DO_SPACES_URL') .'/'. $this->avatar;
        }

        return null;
    }

    public function updateUserRole(UserRole $userRole): self
    {
        $this->userRole()->associate($userRole);
        $this->save();

        return $this;
    }

    public function ticket_notifications(): HasMany
    {
        return $this->hasMany(TicketNotification::class);
    }
}
