<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLAvatarCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_AVATAR;

    public function isAllowAvatarView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::AVATAR,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowAvatarEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::AVATAR,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }
}
