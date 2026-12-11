@extends('main')

@section('assets')
@vite(['resources/css/style.css', 'resources/js/index.js'])
@endsection

@section('content')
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
                                            <span class="hw-deadline-icon" aria-hidden="true"></span>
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
                                            <div class="note-preview-content">
                                                {!! $note->content ?: 'Пустая заметка' !!}
                                            </div>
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
                                    <span class="home-add-file-icon" aria-hidden="true"></span>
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

        
    </main>
@endsection
