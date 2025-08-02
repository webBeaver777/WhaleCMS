<?php

namespace App\Support\Menu;

class Avatar extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->avatar()->isAllowAvatarView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'avatar.index',
                'icon' => 'far fa-user-circle',
                'name' => 'Аватары',
                'link' => route('avatar.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
