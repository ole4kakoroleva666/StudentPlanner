<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Профиль – SP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('media/favicon.svg') }}">
    @vite(['resources/css/profile.css', 'resources/js/profile.js'])
</head>

<body>
    <header>
        <nav>
            <a href="/">
                <img class="logotip" src="{{ asset('media/newlogo.svg') }}" alt="Логотип">
            </a>
            <a href="/">Главная</a>
            <a href="/task">Задачи</a>
            <a href="/calendar">Календарь</a>
            <a href="/homework">Домашнее задание</a>
            <a href="/shedule">Расписание</a>
            <a href="/notes">Заметки</a>
            <a href="/privateFiels">Моё</a>

            @php
                $headerUser = auth()->user();
                $hasHeaderAvatar = $headerUser && $headerUser->avatar;
            @endphp
            <div class="header-actions">
                @if($headerUser)
                    <div class="notif-wrapper" id="notifWrapper">
                        <button type="button" class="notif-btn" id="notifToggleBtn" title="Уведомления" aria-expanded="false">
                            <svg class="notif-bell-icon" width="26" height="26" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M16.2554 13.915C15.7732 13.4851 15.3511 12.9924 15.0004 12.45C14.6171 11.7014 14.3876 10.8836 14.3254 10.045V7.57495C14.3287 6.25776 13.8509 4.98469 12.9818 3.99494C12.1126 3.00519 10.912 2.36688 9.60539 2.19995V1.55495C9.60539 1.37792 9.53506 1.20814 9.40988 1.08296C9.2847 0.957777 9.11492 0.887451 8.93789 0.887451C8.76086 0.887451 8.59108 0.957777 8.4659 1.08296C8.34072 1.20814 8.27039 1.37792 8.27039 1.55495V2.20995C6.97552 2.38891 5.78938 3.03108 4.93165 4.0175C4.07393 5.00393 3.60276 6.26777 3.60539 7.57495V10.045C3.54317 10.8836 3.31366 11.7014 2.93039 12.45C2.58583 12.9911 2.17049 13.4838 1.69539 13.915C1.64206 13.9618 1.59931 14.0195 1.57 14.0841C1.54069 14.1488 1.52548 14.219 1.52539 14.29V14.97C1.52539 15.1026 1.57807 15.2297 1.67184 15.3235C1.76561 15.4173 1.89278 15.47 2.02539 15.47H15.9254C16.058 15.47 16.1852 15.4173 16.2789 15.3235C16.3727 15.2297 16.4254 15.1026 16.4254 14.97V14.29C16.4253 14.219 16.4101 14.1488 16.3808 14.0841C16.3515 14.0195 16.3087 13.9618 16.2554 13.915ZM2.56539 14.47C3.03049 14.0205 3.44007 13.5169 3.78539 12.97C4.26829 12.0659 4.54973 11.0681 4.61039 10.045V7.57495C4.59056 6.98897 4.68885 6.40499 4.89941 5.85778C5.10997 5.31058 5.4285 4.81134 5.83601 4.3898C6.24353 3.96826 6.73171 3.63303 7.27148 3.40409C7.81125 3.17514 8.39157 3.05715 8.97789 3.05715C9.56421 3.05715 10.1445 3.17514 10.6843 3.40409C11.2241 3.63303 11.7122 3.96826 12.1198 4.3898C12.5273 4.81134 12.8458 5.31058 13.0564 5.85778C13.2669 6.40499 13.3652 6.98897 13.3454 7.57495V10.045C13.406 11.0681 13.6875 12.0659 14.1704 12.97C14.5157 13.5169 14.9253 14.0205 15.3904 14.47H2.56539Z" fill="#64677E"/>
                                <path d="M9.00016 17.14C9.31512 17.1327 9.61738 17.0143 9.85346 16.8057C10.0895 16.5971 10.2442 16.3117 10.2902 16H7.66016C7.70739 16.3202 7.86932 16.6123 8.11581 16.822C8.3623 17.0317 8.67657 17.1447 9.00016 17.14Z" fill="#64677E"/>
                            </svg>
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

    <main>
        <section>
            <div class="container"
                 id="profilePage"
                 data-avatar-url="{{ route('profile.avatar.update') }}"
                 data-avatar-delete-url="{{ route('profile.avatar.delete') }}"
                 data-info-url="{{ route('profile.info.update') }}"
                 data-password-url="{{ route('profile.password.update') }}">

                <div class="title">
                    <a href="/">
                        <img src="{{ asset('media/back.svg') }}" alt="Назад">
                    </a>
                    <p>Профиль</p>
                </div>

                <div class="profile-box">

                    <aside class="profile-left">
                        <div class="card profile-card" id="avatarDropzone">
                            <div class="profile-banner"></div>

                            <div class="avatar-box">
                                <input type="file"
                                       id="avatarInput"
                                       class="avatar-input"
                                       accept="image/jpeg,image/png,image/webp,image/gif">

                                <label for="avatarInput"
                                       class="avatar-circle"
                                       title="Нажмите или перетащите фото для загрузки">
                                    <img id="avatarImage"
                                         src="{{ $user->avatar_url }}"
                                         alt="Аватар"
                                         class="{{ $user->avatar ? 'is-custom' : '' }}">
                                    <span class="avatar-overlay">
                                        <span>Изменить</span>
                                    </span>
                                </label>
                            </div>

                            <div class="profile-info">
                                <h2 class="profile-nickname" id="profileNickname">{{ $user->username }}</h2>

                                <span class="group-badge {{ $user->study_group ? '' : 'is-hidden' }}"
                                      id="profileGroupBadge">{{ $user->study_group }}</span>

                                <p class="profile-joined">На сайте с {{ $user->created_at?->format('d.m.Y') ?? '—' }}</p>

                                <div class="avatar-buttons">
                                    <label for="avatarInput" class="btn-upload">Загрузить фото</label>
                                    <button type="button"
                                            id="deleteAvatarBtn"
                                            class="btn-delete"
                                            {{ $user->avatar ? '' : 'hidden' }}>Удалить</button>
                                </div>
                                <p class="avatar-hint">JPG, PNG, WEBP или GIF до 5 МБ</p>

                                <div class="stats">
                                    <div class="stat-box">
                                        <span class="stat-num">{{ $stats['tasks_completed'] }}/{{ $stats['tasks_total'] }}</span>
                                        <span class="stat-text">Задач</span>
                                    </div>
                                    <div class="stat-box">
                                        <span class="stat-num">{{ $stats['notes_count'] }}</span>
                                        <span class="stat-text">Заметок</span>
                                    </div>
                                    <div class="stat-box">
                                        <span class="stat-num">{{ $stats['files_count'] }}</span>
                                        <span class="stat-text">Файлов</span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('logout') }}" class="exit-form">
                                    @csrf
                                    <button type="submit" class="exit">Выйти из аккаунта</button>
                                </form>
                            </div>
                        </div>
                    </aside>

                    <div class="profile-right">
                        <div class="card">
                            <div class="card-head">
                                <h2>Личные данные</h2>
                            </div>
                            <div class="card-body">

                                <div class="profile-item" data-field="username">
                                    <div class="item-top">
                                        <div class="item-info">
                                            <span class="item-label">Имя пользователя</span>
                                            <p class="item-value" data-field-display="username">{{ $user->username }}</p>
                                        </div>
                                        <button type="button" class="edit-btn" data-edit-trigger="username">
                                            <img src="{{ asset('media/edit.svg') }}" alt="">
                                            <span>Изменить</span>
                                        </button>
                                    </div>
                                    <div class="item-editor" data-editor="username" hidden>
                                        <input type="text" class="item-input" value="{{ $user->username }}" maxlength="20" placeholder="Введите имя пользователя">
                                        <p class="item-error" data-error="username"></p>
                                        <div class="item-actions">
                                            <button type="button" class="btn-save" data-save="username">Сохранить</button>
                                            <button type="button" class="btn-cancel" data-cancel="username">Отмена</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="profile-item" data-field="email">
                                    <div class="item-top">
                                        <div class="item-info">
                                            <span class="item-label">Электронная почта</span>
                                            <p class="item-value" data-field-display="email">{{ $user->email }}</p>
                                        </div>
                                        <button type="button" class="edit-btn" data-edit-trigger="email">
                                            <img src="{{ asset('media/edit.svg') }}" alt="">
                                            <span>Изменить</span>
                                        </button>
                                    </div>
                                    <div class="item-editor" data-editor="email" hidden>
                                        <input type="email" class="item-input" value="{{ $user->email }}" maxlength="255" placeholder="Введите email">
                                        <p class="item-error" data-error="email"></p>
                                        <div class="item-actions">
                                            <button type="button" class="btn-save" data-save="email">Сохранить</button>
                                            <button type="button" class="btn-cancel" data-cancel="email">Отмена</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="profile-item" data-field="password">
                                    <div class="item-top">
                                        <div class="item-info">
                                            <span class="item-label">Пароль</span>
                                            <p class="item-value" data-field-display="password">••••••••</p>
                                        </div>
                                        <button type="button" class="edit-btn" data-edit-trigger="password">
                                            <img src="{{ asset('media/edit.svg') }}" alt="">
                                            <span>Изменить</span>
                                        </button>
                                    </div>
                                    <div class="item-editor" data-editor="password" hidden>
                                        <div class="password-inputs">
                                            <input type="password" class="item-input" id="currentPassword" placeholder="Текущий пароль" autocomplete="current-password">
                                            <input type="password" class="item-input" id="newPassword" placeholder="Новый пароль (минимум 6 символов)" autocomplete="new-password">
                                            <input type="password" class="item-input" id="newPasswordConfirm" placeholder="Повторите новый пароль" autocomplete="new-password">
                                        </div>
                                        <p class="item-error" data-error="password"></p>
                                        <div class="item-actions">
                                            <button type="button" class="btn-save" data-save="password">Обновить пароль</button>
                                            <button type="button" class="btn-cancel" data-cancel="password">Отмена</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="profile-item" data-field="study_group">
                                    <div class="item-top">
                                        <div class="item-info">
                                            <span class="item-label">Учебная группа</span>
                                            <p class="item-value {{ $user->study_group ? '' : 'is-empty' }}"
                                               data-field-display="study_group"
                                               data-placeholder="Не указано">{{ $user->study_group ?: 'Не указано' }}</p>
                                        </div>
                                        <button type="button" class="edit-btn" data-edit-trigger="study_group">
                                            <img src="{{ asset('media/edit.svg') }}" alt="">
                                            <span>Изменить</span>
                                        </button>
                                    </div>
                                    <div class="item-editor" data-editor="study_group" hidden>
                                        <input type="text" class="item-input" value="{{ $user->study_group ?? '' }}" maxlength="100" placeholder="432">
                                        <p class="item-error" data-error="study_group"></p>
                                        <div class="item-actions">
                                            <button type="button" class="btn-save" data-save="study_group">Сохранить</button>
                                            <button type="button" class="btn-cancel" data-cancel="study_group">Отмена</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="profile-item" data-field="bio">
                                    <div class="item-top">
                                        <div class="item-info">
                                            <span class="item-label">О себе / Цель на семестр</span>
                                            <p class="item-value {{ $user->bio ? '' : 'is-empty' }}"
                                               data-field-display="bio"
                                               data-placeholder="Расскажите немного о себе">{{ $user->bio ?: 'Расскажите немного о себе' }}</p>
                                        </div>
                                        <button type="button" class="edit-btn" data-edit-trigger="bio">
                                            <img src="{{ asset('media/edit.svg') }}" alt="">
                                            <span>Изменить</span>
                                        </button>
                                    </div>
                                    <div class="item-editor" data-editor="bio" hidden>
                                        <textarea class="item-input item-textarea" rows="3" maxlength="300" placeholder="Например: Готовлюсь к сессии, учу Laravel">{{ $user->bio ?? '' }}</textarea>
                                        <p class="item-error" data-error="bio"></p>
                                        <div class="item-actions">
                                            <button type="button" class="btn-save" data-save="bio">Сохранить</button>
                                            <button type="button" class="btn-cancel" data-cancel="bio">Отмена</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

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
                            <img src="{{ asset('media/goglenew.svg') }}" alt="google">
                            <img src="{{ asset('media/telegram.svg') }}" alt="telegram">
                            <img src="{{ asset('media/vk.svg') }}" alt="vk">
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2026 StudentPlanner. Все права защищены.</p>
            </div>
        </footer>

        <div class="toast" id="profileToast" role="status" aria-live="polite"></div>
    </main>
</body>

</html>
