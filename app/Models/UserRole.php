<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\DTO\User\Role\StoreDTOInterface;

/**
 * @property int $id
 * @property string $name
 * @property bool $is_enable
 * @property int $updated_by
 *
 */
class UserRole extends Model
{
    protected $table = 'user_roles';

    public const ROLE_SUPER_ADMIN = 'SuperAdmin';

    public static function store(StoreDTOInterface $storeDTO): self
    {
        $userRole = new self();
        $userRole->name = $storeDTO->getName();

        $userRole->save();

        return $userRole;
    }

    public function updateDetails(StoreDTOInterface $storeDTO): self
    {
        $this->name = $storeDTO->getName();
        $this->save();

        return $this;
    }

    /** RELATIONS */

    public function acl(): HasMany
    {
        return $this->hasMany(ACL::class, 'user_role_id', 'id');
    }

    public function isSuperAdminRole(): bool
    {
        return $this->name === self::ROLE_SUPER_ADMIN;
    }
}
