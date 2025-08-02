<?php

namespace App\Support\Menu;

use App\Services\ACL\CheckServices\ACLCheckService;

class BaseMenu
{
    protected static function getACL()
    {
        return app(ACLCheckService::class);
    }

    protected static function getCurrentUser()
    {
        return auth()->user();
    }
}
