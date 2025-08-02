<?php

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLNotificationsCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_NOTIFICATION;

    public function isAllowNotificationsView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::NOTIFICATIONS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowNotificationsStore(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::NOTIFICATIONS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_STORE
        );
    }

    public function isAllowNotificationsEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::NOTIFICATIONS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowNotificationsDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::NOTIFICATIONS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}
