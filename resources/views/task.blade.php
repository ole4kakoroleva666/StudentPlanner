@extends('main')


@section('assets')
@vite(['resources/css/task.css', 'resources/js/task.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">

                <div class="title">
                    <a href="/" title="На главную">
                        <img src="{{ asset('media/back.svg') }}" alt="Назад">
                    </a>
                    <p>Задачи</p>
                </div>

                <div class="task-create-card">
                    <form method="POST" action="{{ route('tasks.store') }}" id="addTaskForm" class="task-create-form">
                        @csrf
                        <div class="task-create-input-wrapper">
                            <input type="text" name="task_text" id="taskTextInput" placeholder="Написать новую задачу..." required autocomplete="off">
                        </div>

                        <div class="task-create-actions">
                            <div class="task-deadline-picker" id="deadlinePickerBtn" title="Выбрать срок сдачи">
                                <img src="{{ asset('media/calendar.svg') }}" alt="Календарь" class="deadline-icon">
                                <input type="date" name="deadline" id="deadlineDate" class="hidden-date-input">
                                <span class="deadline-text" id="deadlineDisplay">Срок сдачи</span>
                                <button type="button" class="deadline-clear-btn" id="deadlineClearBtn" title="Сбросить срок">&times;</button>
                            </div>

                            <button type="submit" class="task-submit-btn" id="addTaskSubmitBtn">
                                <img src="{{ asset('media/plus.svg') }}" alt="Плюс">
                                <span>Добавить</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="tasks-toolbar">
                    <div class="tasks-filters">
                        <button type="button" class="tasks-filter-btn active" data-filter="todo">
                            К выполнению (<span id="countTodo">{{ $tasks->where('status', 'todo')->count() }}</span>)
                        </button>
                        <button type="button" class="tasks-filter-btn" data-filter="in_progress">
                            В работе (<span id="countInProgress">{{ $tasks->where('status', 'in_progress')->count() }}</span>)
                        </button>
                        <button type="button" class="tasks-filter-btn" data-filter="completed">
                            Выполненные (<span id="countCompleted">{{ $tasks->where('status', 'completed')->count() }}</span>)
                        </button>
                        <button type="button" class="tasks-filter-btn" data-filter="all">
                            Все (<span id="countAll">{{ $tasks->count() }}</span>)
                        </button>
                    </div>

                    <div class="tasks-stats">
                        Выполнено: <strong id="progressText">{{ $tasks->where('status', 'completed')->count() }} из {{ $tasks->count() }}</strong>
                    </div>
                </div>

                <div class="tasks-list" id="tasksContainer">
                    @forelse($tasks as $task)
                        @php
                            $status = $task->status ?? ($task->is_completed ? 'completed' : 'todo');
                        @endphp
                        <div class="task-item {{ $status === 'completed' ? 'is-completed' : '' }} {{ $status === 'in_progress' ? 'is-in-progress' : '' }}"
                             data-id="{{ $task->id }}"
                             data-status="{{ $status }}">

                            <div class="task-checkbox-wrapper">
                                <input type="checkbox" id="task_{{ $task->id }}" class="task-checkbox" {{ $status === 'completed' ? 'checked' : '' }} title="{{ $status === 'completed' ? 'Вернуть в список' : 'Отметить как выполненную' }}">
                            </div>

                            <div class="task-body">
                                <div class="task-title-row">
                                    @if($status === 'in_progress')
                                        <span class="task-status-badge in-progress">В работе</span>
                                    @endif
                                    <label for="task_{{ $task->id }}" class="task-text" title="{{ $task->title }}">
                                        {{ $task->title }}
                                    </label>
                                </div>
                            </div>

                            <div class="task-meta">
                                @if($task->deadline)
                                    <div class="task-deadline-badge" title="Срок сдачи">
                                        <img src="{{ asset('media/calendar.svg') }}" alt="Календарь">
                                        <span>до {{ \Carbon\Carbon::parse($task->deadline)->format('d.m.y') }}</span>
                                    </div>
                                @endif

                                <div class="task-action-buttons">
                                    @if($status === 'todo')
                                        <button type="button" class="task-btn-status start" data-action="start" title="Взять в работу прямо сейчас">
                                            <span>В работу</span>
                                        </button>
                                    @elseif($status === 'in_progress')
                                        <button type="button" class="task-btn-status pause" data-action="pause" title="Отложить обратно в список">
                                            <span>Отложить</span>
                                        </button>
                                    @elseif($status === 'completed')
                                        <button type="button" class="task-btn-status restart" data-action="restart" title="Вернуть задачу в список">
                                            <span>Вернуть</span>
                                        </button>
                                    @endif
                                </div>

                                <button type="button" class="task-delete-btn" title="Удалить задачу" data-id="{{ $task->id }}">
                                    <img src="{{ asset('media/delete.svg') }}" alt="Удалить">
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state" id="emptyState">
                            <p>У вас пока нет задач. Добавьте первую задачу в строке выше!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        
    </main>
@endsection
