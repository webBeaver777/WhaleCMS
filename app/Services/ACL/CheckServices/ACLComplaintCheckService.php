<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLComplaintCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_ADMIN;

    public function isAllowComplaintsView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::ADMIN,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowComplaintsEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::ADMIN,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }
}
