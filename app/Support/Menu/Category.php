<?php

namespace App\Support\Menu;

class Category extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->categories()->isAllowCategoriesView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'category.index' || $activePage === 'category.create',
                'icon' => 'fab fa-laravel',
                'name' => 'Категории',
                'link' => route('category.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'category.index',
                        'name' => 'Список категорий',
                        'link' => route('category.index'),
                    ],
                    [
                        'active' => $activePage === 'category.create',
                        'name' => 'Создать новую',
                        'link' => route('category.create'),
                    ],
                ],
            ];
        }

        return null;
    }
}
