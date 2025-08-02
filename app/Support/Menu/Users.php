<?php

namespace App\Support\Menu;

class Users extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->admins()->isAllowAdminsView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'user.index' || $activePage === 'user.statistic.index',
                'icon' => 'tim-icons icon-single-02',
                'name' => 'Пользователи',
                'link' => route('user.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'user.index',
                        'name' => 'Список пользователей',
                        'link' => route('user.index'),
                    ],
                    [
                        'active' => $activePage === 'user.statistic.index',
                        'name' => 'Новые пользователи',
                        'link' => route('user.statistic.index'),
                    ],
                ],
            ];
        }

        return null;
    }
}
