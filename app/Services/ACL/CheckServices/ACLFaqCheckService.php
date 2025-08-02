<?php

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLFaqCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_FAQ;

    public function isAllowFaqView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::FAQ,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowFaqStore(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::FAQ,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_STORE
        );
    }

    public function isAllowFaqEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::FAQ,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowFaqDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::FAQ,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}