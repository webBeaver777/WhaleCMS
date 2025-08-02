<?php

declare(strict_types=1);

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLUserStatisticCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_USER_STATISTIC;

    public function isAllowUserStatisticView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMap::USER_STATISTIC,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }
}
