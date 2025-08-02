<?php

namespace App\Support\Menu;

class ForceCoin extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->forcecoin()->isAllowForceCoinView(self::getCurrentUser())) {
            return [
                'active' => in_array($activePage, [
                    'forcecoin.smart-contracts.index',
                ]),
                'icon' => 'tim-icons icon-book-bookmark',
                'name' => 'ForceCoin',
                'link' => route('forcecoin.smart-contracts.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'forcecoin.smart-contracts.index',
                        'name' => 'Smart contracts',
                        'link' => route('forcecoin.smart-contracts.index'),
                    ],
                    [
                        'active' => $activePage === 'forcecoin.faq.index',
                        'name' => 'FAQ',
                        'link' => route('forcecoin.faq.index'),
                    ],
                    [
                        'active' => $activePage === 'forcecoin.roadmap.index',
                        'name' => 'Roadmap',
                        'link' => route('forcecoin.roadmap.index'),
                    ],
                    [
                        'active' => $activePage === 'forcecoin.about.index',
                        'name' => 'About',
                        'link' => route('forcecoin.about.index'),
                    ],
                ],
            ];
        }

        return null;
    }
}
