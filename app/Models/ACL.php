<?php

declare(strict_types=1);

namespace App\Models;

use App\DTO\ACL\StoreDTOInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * @property int $user_role_id
 * @property string $group
 * @property string $name
 * @property string $type
 * @property string $action
 * @property bool $is_enable
 *
 * RELATIONS
 * @property UserRole $userRole
 */
class ACL extends Model
{
    protected $table = 'acl';

    public static function store(StoreDTOInterface $storeDTO): self
    {
        $acl = new self();

        $acl->userRole()->associate($storeDTO->getUserRole());
        $acl->group = $storeDTO->getGroup();
        $acl->name = $storeDTO->getName();
        $acl->type = $storeDTO->getType();
        $acl->action = $storeDTO->getAction();
        $acl->is_enable = $storeDTO->isEnable();
        $acl->save();

        return $acl;
    }

    public function updateDetails(StoreDTOInterface $storeDTO): self
    {
        $this->is_enable = $storeDTO->isEnable();
        $this->save();

        return $this;
    }

    /** RELATIONS */

    public function userRole(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'user_role_id', 'id');
    }
}
