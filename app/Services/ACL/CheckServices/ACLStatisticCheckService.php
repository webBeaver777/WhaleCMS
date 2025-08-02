<?php

namespace App\Services\ACL\CheckServices;

use App\Enum\ACL\ACLMap;
use App\Models\Admin;

class ACLStatisticCheckService extends AbstractACLCheckService
{
    private const GROUP = ACLMap::GROUP_STATISTIC;

    public function isAllowStatisticView(Admin $admin): bool
    {
        return $this->isAllowAction(
            $admin,
            self::GROUP,
            ACLMAP::STATISTIC,
            ACLMap::TYPE_CRUD,
            ACLMap::ACTION_VIEW
        );
    }
}
