<?php

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLCategoriesCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_CATEGORY;

    public function isAllowCategoriesView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::CATEGORIES_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowCategoriesStore(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CATEGORIES_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_STORE
        );
    }

    public function isAllowCategoriesEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CATEGORIES_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowCategoriesDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::CATEGORIES_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}
