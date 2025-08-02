<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLSettingsCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_SETTING;

    public function isAllowSettingEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::SETTING,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }
}
