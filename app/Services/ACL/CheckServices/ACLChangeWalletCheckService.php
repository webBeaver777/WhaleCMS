<?php

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLChangeWalletCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_CHANGE_WALLET;

    public function isAllowChangeWalletView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CHANGE_WALLET,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowChangeWalletEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CHANGE_WALLET,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowChangeWalletDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CHANGE_WALLET,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}
