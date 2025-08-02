<?php

namespace App\Support\Menu;

class Options extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->options()->isAllowOptionView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'options.index',
                'icon' => 'tim-icons icon-settings',
                'name' => 'Настройки',
                'link' => route('options.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
