<?php

namespace App\Support\Menu;

class Post extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->posts()->isAllowPostView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'post.index' || $activePage === 'post.create',
                'icon' => 'tim-icons icon-image-02',
                'name' => 'Посты',
                'link' => route('post.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'post.index',
                        'name' => 'Список постов',
                        'link' => route('post.index'),
                    ],
                    [
                        'active' => $activePage === 'post.create',
                        'name' => 'Создать новый',
                        'link' => route('post.create'),
                    ],
                ],
            ];
        }

        return null;
    }
}
