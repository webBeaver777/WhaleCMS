<?php

namespace App\Support\Menu;

class Notification extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->notifications()->isAllowNotificationsView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'notification.index' || $activePage === 'notification.create',
                'icon' => 'fas fa-bell',
                'name' => 'Уведомления',
                'link' => route('notification.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'notification.index',
                        'name' => 'Список уведомлений',
                        'link' => route('notification.index'),
                    ],
                    [
                        'active' => $activePage === 'notification.create',
                        'name' => 'Создать новый',
                        'link' => route('notification.create'),
                    ],
                ],
            ];
        }

        return null;
    }
}
