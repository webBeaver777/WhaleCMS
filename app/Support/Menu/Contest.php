<?php

namespace App\Support\Menu;

class Contest extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->contest()->isAllowContestView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'contest.index' || $activePage === 'contest.create',
                'icon' => 'tim-icons icon-trophy',
                'name' => 'Конкурсы',
                'link' => route('contest.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'contest.index',
                        'name' => 'Список конкурсов',
                        'link' => route('contest.index'),
                    ],
                    [
                        'active' => $activePage === 'contest.create',
                        'name' => 'Создать новый',
                        'link' => route('contest.create'),
                    ],
                ],
            ];
        }

        return null;
    }
}
