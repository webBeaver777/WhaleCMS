<?php

namespace App\Support\Menu;

class Testimonials extends BaseMenu
{
    public static function render($activePage): ?array
    {
        if (self::getACL()->testimonials()->isAllowVideoTestimonialsView(self::getCurrentUser())) {
            return [
                'active' => $activePage === 'testimonials-text.index' || $activePage === 'testimonial-video.index',
                'icon' => 'tim-icons icon-chat-33',
                'name' => 'Отзывы',
                'link' => route('testimonials-text.index'),
                'badge' => null,
                'items' => [
                    [
                        'active' => $activePage === 'testimonials-text.index',
                        'name' => 'Текстовые отзывы',
                        'link' => route('testimonials-text.index'),
                    ],
                    [
                        'active' => $activePage === 'testimonial-video.index',
                        'name' => 'Видео отзывы',
                        'link' => route('testimonial-video.index'),
                    ],
                ],
            ];
        }

        return null;
    }
}
