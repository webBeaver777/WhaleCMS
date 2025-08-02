<?php

namespace App\Support\Menu;

class Report extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->report()->isAllowReportView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'reports.tickets' || $activePage === 'reports.evaluated.tickets',
                'icon' => 'tim-icons icon-notes',
                'name' => 'Отчеты',
                'link' => route('reports.tickets'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'reports.tickets',
                        'name' => 'Тикеты',
                        'link' => route('reports.tickets'),
                    ],
                    [
                        'active' => $activePage === 'reports.evaluated.tickets',
                        'name' => 'Оцененные тикеты',
                        'link' => route('reports.evaluated.tickets'),
                    ],
                ],
            ];
        }

        return null;
    }
}
