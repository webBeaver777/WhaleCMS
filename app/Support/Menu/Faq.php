<?php

namespace App\Support\Menu;

class Faq extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if(self::getACL()->faq()->isAllowFaqView(self::getCurrentUser())) {
            return [
                'active' => str_contains($activePage, 'faq'),
                'icon' => 'fas fa-question',
                'name' => 'FAQ',
                'link' => route('faq.sections.index'),
                'badge' => null,
                'items' => [],
            ];
        }

        return null;
    }
}
