<?php

namespace App\Support\Menu;

class Roles extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->admins()->isAllowAdminsView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'roles.index' || $activePage === 'roles.create',
                'icon' => 'fas fa-tags',
                'name' => 'Роли',
                'link' => route('user.role.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
