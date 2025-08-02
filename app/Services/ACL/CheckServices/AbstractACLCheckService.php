<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Models\ACL;
use App\Models\Admin;

class AbstractACLCheckService
{
    protected function isAllowAction(
        Admin $admin,
        string $group,
        string $name,
        string $type,
        string $action
    ): bool {
        /** @var ACL|null $acl */
        $acl = $admin->getUserRole()->acl()
            ->where('group', $group)
            ->where('name', $name)
            ->where('type', $type)
            ->where('action', $action)
            ->first();

        return $acl && $acl->is_enable;
    }
}
