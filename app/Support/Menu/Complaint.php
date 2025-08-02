<?php

namespace App\Support\Menu;

class Complaint extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->complaint()->isAllowComplaintsView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'complaint.index',
                'icon' => 'tim-icons icon-alert-circle-exc',
                'name' => 'Жалобы',
                'link' => route('complaint.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
