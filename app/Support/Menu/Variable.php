<?php

namespace App\Support\Menu;

class Variable extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->variables()->isAllowVariableView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'variable.index' || $activePage === 'variable.create',
                'icon' => 'fa fa-chart-area',
                'name' => 'Статистика',
                'link' => route('variable.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'variable.index',
                        'name' => 'Список переменных',
                        'link' => route('variable.index'),
                    ],
                    [
                        'active' => $activePage === 'variable.create',
                        'name' => 'Создать новый',
                        'link' => route('variable.create'),
                    ],
                ],
            ];
        }

        return null;
    }
}
