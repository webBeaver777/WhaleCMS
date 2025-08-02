<?php

namespace App\Support\Menu;

class Content extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->content()->isAllowContentView(self::getCurrentUser())) {
            return [
                'active' => in_array($activePage, [
                    'content.about.index',
                    'content.roadmap.index',
                    'content.files.index',
                    'content.footer.index',
                    'content.terms.index'
                ]),
                'icon' => 'tim-icons icon-book-bookmark',
                'name' => 'Контент',
                'link' => route('content.roadmap.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'content.about.index',
                        'name' => 'About',
                        'link' => route('content.about.index'),
                    ],
                    [
                        'active' => $activePage === 'content.files.index',
                        'name' => 'Files',
                        'link' => route('content.files.index'),
                    ],
                    [
                        'active' => $activePage === 'content.footer.index',
                        'name' => 'Footer',
                        'link' => route('content.footer.index'),
                    ],
                    [
                        'active' => $activePage === 'content.roadmap.index',
                        'name' => 'Roadmap',
                        'link' => route('content.roadmap.index'),
                    ],
                    [
                        'active' => $activePage === 'content.terms.index',
                        'name' => 'Terms',
                        'link' => route('content.terms.index'),
                    ],
                    [
                        'active' => $activePage === 'content.smart-contracts.index',
                        'name' => 'Smart Contracts',
                        'link' => route('content.smart-contracts.index'),
                    ],
                ],
            ];
        }

        return null;
    }
}
