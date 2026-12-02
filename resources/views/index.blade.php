<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Главная – SP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('media/favicon.svg') }}">
    @vite(['resources/css/style.css', 'resources/js/index.js'])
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
            <div class="container">

                <div class="cards">

                    <div class="card">
                        <div class="card-head">
                            <a href="/task">
                                <h2>Задачи ➔</h2>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="card-body-input">
                                <input type="text" id="taskInput" placeholder="Написать задачу...">
                                <button id="addTaskBtn">Добавить</button>
                            </div>

                            <div class="card-body-tasks" id="tasksContainer">
                                @forelse($tasks ?? [] as $task)
                                    <div class="card-body-tasks-task" data-id="{{ $task->id }}">
                                        <input type="checkbox" id="task_{{ $task->id }}" {{ $task->is_completed ? 'checked' : '' }}>
                                        <div class="task-text-content {{ $task->deadline ? 'has-deadline' : '' }}">
                                            <label for="task_{{ $task->id }}" title="{{ $task->title }}">
                                                {{ $task->title }}
                                            </label>
                                            @if($task->deadline)
                                                <p>
                                                    до {{ \Carbon\Carbon::parse($task->deadline)->format('d.m.y') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="empty-state">У вас пока нет задач. Добавьте первую выше!</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <a href="/calendar">
                                <h2>Календарь ➔</h2>
                            </a>
                        </div>

                        <div class="card-body-calendar">
                            <div class="card-body-calendar-header">
                                <button type="button" class="calendar-btn" id="miniCalPrevBtn">‹</button>
                                <div class="calendar-selects">
                                    <select class="calendar-select" id="miniCalMonthSelect" aria-label="Выбор месяца"></select>
                                    <select class="calendar-select" id="miniCalYearSelect" aria-label="Выбор года"></select>
                                </div>
                                <button type="button" class="calendar-btn" id="miniCalNextBtn">›</button>
                            </div>

                            <div class="calendar">
                                <div class="card-calendar-week">
                                    <div class="week">пн</div>
                                    <div class="week">вт</div>
                                    <div class="week">ср</div>
                                    <div class="week">чт</div>
                                    <div class="week">пт</div>
                                    <div class="week">сб</div>
                                    <div class="week">вс</div>
                                </div>

                                <div class="card-calendar-days" id="miniCalendarDays"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <a href="/homework">
                                <h2>Домашнее задание ➔</h2>
                            </a>
                        </div>

                        <div class="card-body">
                            <div id="hwListView" class="hw-list-view">
                                <div class="card-body-input">
                                    <input type="text" id="hwInput" readonly placeholder="Добавить домашнее задание...">
                                </div>

                                <div class="card-body-tasks"
                                     id="hwContainer"
                                     data-homeworks='@json($homeworksData ?? [])'
                                     data-store-url="{{ route('homework.store') }}">
                                    <p class="empty-state">Домашних заданий пока нет</p>
                                </div>
                            </div>

                            <form id="hwInlineForm" class="hw-inline-form" hidden>
                                <input type="text" id="hwSubjectInput" class="hw-inline-input" placeholder="Предмет" maxlength="120" required>
                                <textarea id="hwDescInput" class="hw-inline-textarea" placeholder="Дз" maxlength="2000" required></textarea>
                                <p id="hwInlineError" class="hw-inline-error" hidden></p>

                                <div class="hw-inline-footer">
                                    <div class="hw-inline-deadline-wrap">
                                        <button type="button" id="hwDeadlineBtn" class="hw-inline-deadline-btn">
                                            <span id="hwDeadlineDisplay">Срок сдачи</span>
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                        </button>
                                        <button type="button" id="hwDeadlineClearBtn" class="hw-inline-deadline-clear" title="Очистить дату" hidden>&times;</button>
                                        <input type="date" id="hwDeadlineInput" class="hw-inline-date-native" tabindex="-1" aria-hidden="true">
                                    </div>

                                    <div class="hw-inline-actions">
                                        <button type="button" id="hwCancelBtn" class="hw-inline-cancel-btn">Отмена</button>
                                        <button type="submit" id="hwSubmitBtn" class="hw-inline-submit-btn">Добавить</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <a href="/shedule">
                                <h2>Расписание ➔</h2>
                            </a>
                        </div>

                        <div class="card-body">
                            <div class="card-body-shedule">

                                <div class="sheduleheader">
                                    <a id="prevDayBtn">Вчера</a>
                                    <p class="data" id="currentDayText">18 ноября, 2026 год (Среда)</p>
                                    <a id="nextDayBtn">Завтра</a>
                                </div>
                                <div class="shedules" id="homeScheduleList"
                                    data-lessons='@json($scheduleData ?? [])'
                                    data-time-icon="{{ asset('media/time.svg') }}"
                                    data-books-icon="{{ asset('media/books.svg') }}"
                                    data-classroom-icon="{{ asset('media/chool.svg') }}"
                                    data-teacher-icon="{{ asset('media/teacher.svg') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <a href="/notes">
                                <h2>Заметки ➔</h2>
                            </a>
                        </div>

                        <div class="card-body">
                            <div id="noteListView" class="hw-list-view">
                                <div class="card-body-input">
                                    <input type="text" id="noteInput" readonly placeholder="Заметка...">
                                </div>

                                <div class="card-body-notes" id="notesContainer">
                                    @forelse($notes ?? [] as $note)
                                        <a href="/notes" class="card-body-notes-note">
                                            <h3>{{ $note->title ?: 'Без названия' }}</h3>
                                            <p>{{ Str::limit(trim(strip_tags($note->content)), 70, '...') ?: 'Пустая заметка' }}</p>
                                        </a>
                                    @empty
                                        <p class="empty-state">Заметок пока нет</p>
                                    @endforelse
                                </div>
                            </div>

                            <form id="noteInlineForm" class="hw-inline-form" hidden>
                                <input type="text" id="noteTitleInput" class="hw-inline-input" placeholder="Название" maxlength="255">
                                <textarea id="noteContentInput" class="hw-inline-textarea" placeholder="Заметка..." maxlength="65535"></textarea>
                                <p id="noteInlineError" class="hw-inline-error" hidden></p>

                                <div class="hw-inline-footer">
                                    <div class="hw-inline-actions">
                                        <button type="button" id="noteCancelBtn" class="hw-inline-cancel-btn">Отмена</button>
                                        <button type="submit" id="noteSubmitBtn" class="hw-inline-submit-btn">Добавить</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <a href="/privateFiels">
                                <h2>Мои файлы ➔</h2>
                            </a>
                        </div>

                        <div class="card-body">
                            <div>
                                <input type="file" id="homeFileInput" hidden multiple>
                                <button type="button" class="card-body-input-plus" id="addFileBtn">
                                    <svg class="icons" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M16 9H9V16H7V9H0V7H7V0H9V7H16V9Z" fill="#636AA3"/>
                                    </svg>
                                    Добавить
                                </button>
                            </div>

                            <div class="card-body-files"
                                 id="filesContainer"
                                 data-upload-url="{{ route('private-files.store') }}"
                                 data-file-icon="{{ asset('media/fiels.svg') }}"
                                 data-download-icon="{{ asset('media/download.svg') }}"
                                 data-delete-icon="{{ asset('media/delete.svg') }}">
                                @forelse($files ?? [] as $file)
                                    <div class="onefile" data-file-id="{{ $file->id }}" data-file-name="{{ $file->original_name }}">
                                        <img class="icons" src="{{ asset('media/fiels.svg') }}" alt="file">
                                        <p class="onefile-name" title="{{ $file->original_name }}">{{ $file->original_name }}</p>
                                        <div class="onefile-actions">
                                            <a href="{{ route('private-files.download', $file) }}" class="onefile-action-btn" title="Скачать">
                                                <img class="icons" src="{{ asset('media/download.svg') }}" alt="Скачать">
                                            </a>
                                            <button type="button" class="onefile-action-btn onefile-delete-btn" data-delete-url="{{ route('private-files.destroy', $file) }}" title="Удалить">
                                                <img class="icons" src="{{ asset('media/delete.svg') }}" alt="Удалить">
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <p class="empty-state">Файлы ещё не загружены</p>
                                @endforelse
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
                            <img src="{{ asset('media/goglenew.svg') }}" alt="gogle">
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
    </main>

</body>
</html>