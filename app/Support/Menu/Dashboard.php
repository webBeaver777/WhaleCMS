<?php

namespace App\Support\Menu;

class Dashboard extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->tickets()->isAllowTicketView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'dashboard.index',
                'icon' => 'fa fa-chart-area',
                'name' => 'Dashboard',
                'link' => route('dashboard.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
