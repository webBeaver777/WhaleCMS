<?php

namespace App\Support;

use App\Support\Menu\Admin;
use App\Support\Menu\Avatar;
use App\Support\Menu\Category;
use App\Support\Menu\Content;
use App\Support\Menu\Contest;
use App\Support\Menu\Faq;
use App\Support\Menu\ForceCoin;
use App\Support\Menu\Notification;
use App\Support\Menu\Post;
use App\Support\Menu\Roles;
use App\Support\Menu\Testimonials;
use App\Support\Menu\Variable;

class MenuManager
{
    public function tree($activePage = null)
    {
        return collect(array_filter([
            'post' => Post::render($activePage),
            'avatar' => Avatar::render($activePage),
            'category' => Category::render($activePage),
            'contest' => Contest::render($activePage),
            'variable' => Variable::render($activePage),
            'notification' => Notification::render($activePage),
            'content' => Content::render($activePage),
            'testimonials' => Testimonials::render($activePage),
            'admins' => Admin::render($activePage),
            'roles' => Roles::render($activePage),
            'faq' => Faq::render($activePage),
        ]));
    }

    public function render($activePage)
    {
        $menu = $this->tree($activePage);

        return view('layouts.navbars.menu', compact('menu'));
    }

    public function firstLink()
    {
        $item = $this->tree()->first();
        return $item ? $item['link'] : route('no.permissions');
    }
}
