<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLVariablesCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_VARIABLE;

    public function isAllowVariableView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::VARIABLE,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowVariableEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::VARIABLE,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowVariableStore(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::VARIABLE,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_STORE
        );
    }

    public function isAllowVariableDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::VARIABLE,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}
