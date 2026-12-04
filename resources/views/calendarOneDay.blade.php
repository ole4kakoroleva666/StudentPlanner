@extends('main')

@section('assets')
@vite(['resources/css/calendarOneDay.css', 'resources/js/calendarOneDay.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">
                <div class="title">
                    <a href="/calendar" id="backToCalendarBtn">
                        <img src="{{ asset('media/back.svg') }}" alt="back">
                    </a>
                    <p>Расписание</p>
                </div>

                <div class="week-mont">
                    <div class="month">
                        <p id="oneDayDateText">20 сентября</p>
                    </div>
                    <div class="week">
                        <p id="oneDayWeekText">Суббота</p>
                    </div>
                </div>

                <div class="main-calendarOneDay">
                    <div class="shedule-calendarOneDay">
                        <div class="shedule-header">
                            <p>Расписание</p>
                            <img src="{{ asset('media/lessonNew.svg') }}" alt="lesson">
                        </div>

                        <div id="lessonsContainer"></div>
                    </div>

                    <div class="right-column">
                        <div class="homeworkblock">
                            <div class="homework-header">
                                <p>Домашнее задание</p>
                                <img src="{{ asset('media/ex.svg') }}" alt="homework">
                            </div>

                            <div class="homework-tasks" id="hwList"></div>
                        </div>

                        <div class="notesblock">
                            <div class="notes-header">
                                <p>Задачи</p>
                            </div>

                            <div class="note-input-box">
                                <input type="text" id="dayNoteInput" placeholder="Добавить задачу...">
                            </div>

                            <div class="notes-list" id="notesList"></div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        
    </main>
@endsection
