<div class="navbar-minimize-fixed">
    <button class="minimize-sidebar btn btn-link btn-just-icon wow">
        <i class="tim-icons icon-align-center visible-on-sidebar-regular text-muted"></i>
        <i class="tim-icons icon-bullet-list-67 visible-on-sidebar-mini text-muted"></i>
    </button>
</div>
<div class="sidebar" data="blue" id="sidebar">


    <!--
      Tip 1: You can change the color of the sidebar using: data-color="blue | green | orange | red"
  -->
    <div class="sidebar-wrapper"> <!-- style="overflow: hidden" ?? -->
        {{ Menu::render($activePage) }}
        <!--
        <ul class="nav">
            <li class="{{ $activePage == 'avatar' ? ' active' : '' }}">
                <a href="/avatar">
                    <i class="far fa-user-circle"></i>
                    <p>{{ __('Аватары') }}</p>
                </a>
            </li>
            <li class="{{ ($menuParent == 'category' || $activePage == 'category.index') ? ' active' : '' }}">
                <a data-toggle="collapse" href="#laravelExamples">
                    <i class="fab fa-laravel"></i>
                    <p>
                        {{ __('Категории') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ ($menuParent == 'category' || $activePage == 'category') ? ' show' : '' }}"
                     id="laravelExamples">
                    <ul class="nav">
                        <li class="{{ $activePage == 'category.index' ? ' active' : '' }}">
                            <a href="/category">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Список категорий') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'category.create' ? ' active' : '' }}">
                            <a href="/category/create">
                                <span class="sidebar-mini-icon">New</span>
                                <span class="sidebar-normal"> {{ __('Создать новую') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ $menuParent == 'post' ? 'active' : '' }}">
                <a data-toggle="collapse" href="#pagesExamples">
                    <i class="tim-icons icon-image-02"></i>
                    <p>
                        {{ __('Посты') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ $menuParent == 'post' ? ' show' : '' }}" id="pagesExamples">
                    <ul class="nav">
                        <li class="{{ $activePage == 'post.index' ? ' active' : '' }}">
                            <a href="/post">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Список постов') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'post.create' ? ' active' : '' }}">
                            <a href="/post/create">
                                <span class="sidebar-mini-icon">New</span>
                                <span class="sidebar-normal"> {{ __('Создать новый') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ $menuParent == 'contest' ? 'active' : '' }}">
                <a data-toggle="collapse" href="#contests">
                    <i class="tim-icons icon-trophy"></i>
                    <p>
                        {{ __('Конкурсы') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ $menuParent == 'contest' ? ' show' : '' }}" id="contests">
                    <ul class="nav">
                        <li class="{{ $activePage == 'contest.index' ? ' active' : '' }}">
                            <a href="/contest">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Список Конкурсов') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'contest.create' ? ' active' : '' }}">
                            <a href="/contest/create">
                                <span class="sidebar-mini-icon">New</span>
                                <span class="sidebar-normal"> {{ __('Создать новый') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ ($menuParent == 'variable' || $activePage == 'variable.index') ? ' active' : '' }}">
                <a data-toggle="collapse" href="#statistics">
                    <i class="fa fa-chart-area"></i>
                    <p>
                        {{ __('Статистика') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div class="collapse {{ ($menuParent == 'variable' || $activePage == 'variable') ? ' show' : '' }}"
                     id="statistics">
                    <ul class="nav">
                        <li class="{{ $activePage == 'variable.index' ? ' active' : '' }}">
                            <a href="/variable">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Список статистики') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'variable.create' ? ' active' : '' }}">
                            <a href="/variable/create">
                                <span class="sidebar-mini-icon">New</span>
                                <span class="sidebar-normal"> {{ __('Создать новую') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ ($menuParent == 'notification' || $activePage == 'notification.index') ? ' active' : '' }}">
                <a data-toggle="collapse" href="#notifications">
                    <i class="fas fa-bell"></i>
                    <p>
                        {{ __('Уведомления') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div
                    class="collapse {{ ($menuParent == 'notification' || $activePage == 'notification') ? ' show' : '' }}"
                    id="notifications">
                    <ul class="nav">
                        <li class="{{ $activePage == 'notification.index' ? ' active' : '' }}">
                            <a href="/notification">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Список уведомлений') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'notification.create' ? ' active' : '' }}">
                            <a href="/notification/create">
                                <span class="sidebar-mini-icon">New</span>
                                <span class="sidebar-normal"> {{ __('Создать новое') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="{{ ($menuParent == 'testimonials' || $activePage == 'testimonials.index') ? ' active' : '' }}">
                <a data-toggle="collapse" href="#testimonials">
                    <i class="tim-icons icon-chat-33"></i>
                    <p>
                        {{ __('Отзывы') }}
                        <b class="caret"></b>
                    </p>
                </a>
                <div
                    class="collapse {{ ($menuParent == 'testimonials' || $activePage == 'testimonials') ? ' show' : '' }}"
                    id="testimonials"
                >
                    <ul class="nav">
                        <li class="{{ $activePage == 'testimonials-text.index' ? ' active' : '' }}">
                            <a href="{{route('testimonials-text.index')}}">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Текстовые отзывы') }} </span>
                            </a>
                        </li>
                        <li class="{{ $activePage == 'video-testimonial.index' ? ' active' : '' }}">
                            <a href="{{route('testimonial-video.index')}}">
                                <span class="sidebar-mini-icon">List</span>
                                <span class="sidebar-normal"> {{ __('Видео отзывы') }} </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>-->
    </div>
</div>
