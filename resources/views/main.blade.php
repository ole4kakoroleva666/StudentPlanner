<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StudentPlanner')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('media/favicon.svg') }}">
    @yield('assets')
</head>
<body>
    @hasSection('hideChrome')
        @yield('content')
    @else
<header>
        <nav>
            <a href="/">
                <img class="logotip" src="{{ asset('media/newlogo.svg') }}" alt="Логотип">
            </a>

            <a href="/">Главная</a>
            <a href="/task" class="{{ request()->routeIs('task') ? 'active' : '' }}">Задачи</a>
            <a href="/calendar" class="{{ request()->routeIs('calendar.*') ? 'active' : '' }}">Календарь</a>
            <a href="/homework" class="{{ request()->routeIs('homework.*') ? 'active' : '' }}">Домашнее задание</a>
            <a href="/shedule" class="{{ request()->routeIs('schedule.*') ? 'active' : '' }}">Расписание</a>
            <a href="/notes" class="{{ request()->routeIs('notes.*') ? 'active' : '' }}">Заметки</a>
            <a href="/privateFiels" class="{{ request()->routeIs('private-files.*') ? 'active' : '' }}">Мои файлы</a>

            @php
                $headerUser = auth()->user();
                $hasHeaderAvatar = $headerUser && $headerUser->avatar;
            @endphp
            <div class="header-actions">
                @if($headerUser)
                    <div class="notif-wrapper" id="notifWrapper">
                        <button type="button" class="notif-btn" id="notifToggleBtn" title="Уведомления" aria-expanded="false">
                            <img class="notif-bell-icon" src="{{ asset('media/notification-bell.svg') }}?v=2" width="26" height="26" alt="" aria-hidden="true">
                            <span class="notif-badge" id="notifBadge" hidden>0</span>
                        </button>

                        <div class="notif-dropdown" id="notifDropdown" hidden>
                            <div class="notif-dropdown-head">
                                <span>Уведомления</span>
                                <button type="button" class="notif-read-all" id="notifReadAllBtn">Прочитать все</button>
                            </div>
                            <div class="notif-list" id="notifList">
                                <div class="notif-empty">Загрузка...</div>
                            </div>
                        </div>
                    </div>
                @endif

                <a href="/profile" class="header-profile-link" title="Профиль">
                    <img src="{{ $hasHeaderAvatar ? $headerUser->avatar_url : asset('media/Profile.svg') }}"
                         alt="Профиль"
                         class="{{ $hasHeaderAvatar ? 'header-avatar' : '' }}"
                         data-header-avatar
                         data-default-src="{{ asset('media/Profile.svg') }}">
                </a>

                <button type="button" class="burger-btn" id="burgerToggleBtn" aria-label="Меню" aria-expanded="false">
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                </button>
            </div>
        </nav>
    </header>
        @yield('content')
<footer>
            <div class="footer-container">
                <div class="footer-left">
                    <img class="footer-logo" src="{{ asset('media/newlogo.svg') }}" alt="Логотип">
                    <p class="footer-desc">Твой личный помощник в обучении</p>
                </div>

                <div class="footer-info">
                    <h4>О нас</h4>
                    <p>“StudentPlanner” — это онлайн-органайзер для учебы,
                        в котором ты сможешь хранить всё самое важное в одном месте</p>
                </div>

                <div class="footer-contact">
                    <h4>Контакты</h4>
                    <p>Email: support@studentplanner.app</p>
                    <p>Версия: 1.0.0</p>

                    <div class="footer-social">
                        <h4>Мы в соцсетях</h4>
                        <div class="social-icons">
                            <a href="https://www.google.com/" aria-label="Google"><img src="{{ asset('media/goglenew.svg') }}" alt="Google"></a>
                            <a href="https://telegram.org/" aria-label="Telegram"><img src="{{ asset('media/telegram.svg') }}" alt="Telegram"></a>
                            <a href="https://vk.com/" aria-label="ВКонтакте"><img src="{{ asset('media/vk.svg') }}" alt="ВКонтакте"></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2026 StudentPlanner. Все права защищены.</p>
            </div>
        </footer>
    @endif
</body>
</html>
