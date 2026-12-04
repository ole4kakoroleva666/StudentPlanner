@extends('main')


@section('assets')
@vite(['resources/css/profile.css', 'resources/js/profile.js'])
@endsection

@section('content')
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
                                            <input type="password" class="item-input" id="newPassword" placeholder="Новый пароль (6+ символов, буквы и цифры)" autocomplete="new-password">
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

        

        <div class="toast" id="profileToast" role="status" aria-live="polite"></div>
    </main>
@endsection
