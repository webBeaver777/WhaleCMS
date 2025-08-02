<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLPostsCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_POST;

    public function isAllowPostView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::POSTS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }

    public function isAllowPostStore(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::POSTS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_STORE
        );
    }

    public function isAllowPostEdit(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::POSTS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_EDIT
        );
    }

    public function isAllowPostDelete(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::POSTS_LIST,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_DELETE
        );
    }
}
