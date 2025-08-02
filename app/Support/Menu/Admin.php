<?php

namespace App\Support\Menu;

class Admin extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getCurrentUser()->userRole->name === 'SuperAdmin') {
            return [
                'active' => in_array($activePage, ['admin.management.index', 'admin.management.create', 'admin.management.edit']),
                'icon' => 'tim-icons icon-settings-gear-63',
                'name' => 'Администраторы',
                'link' => route('admin.management.index'),
                'badge' => null,
                'items' => []
            ];
        }

        return null;
    }
}