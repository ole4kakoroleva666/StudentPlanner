@extends('main')

@section('assets')
@vite(['resources/css/calendar.css', 'resources/js/calendar.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">
                <div class="title">
                    <a href="/" id="backBtn" title="На главную">
                        <img src="{{ asset('media/back.svg') }}" alt="Назад">
                    </a>
                    <p>Календарь</p>
                </div>

                <div class="month-controls">
                    <div class="calendar-page-nav">
                        <button type="button" class="calendar-page-btn" id="calPrevBtn" aria-label="Предыдущий месяц">‹</button>

                        <div class="calendar-page-selects">
                            <select class="calendar-page-select" id="calMonthSelect" aria-label="Выбор месяца"></select>
                            <select class="calendar-page-select" id="calYearSelect" aria-label="Выбор года"></select>
                        </div>

                        <button type="button" class="calendar-page-btn" id="calNextBtn" aria-label="Следующий месяц">›</button>
                    </div>
                </div>

                <div class="calendar-wrapper">
                    <div class="calendar-header">
                        <div class="week-day"><span class="day-full">Понедельник</span><span class="day-short">Пн</span></div>
                        <div class="week-day"><span class="day-full">Вторник</span><span class="day-short">Вт</span></div>
                        <div class="week-day"><span class="day-full">Среда</span><span class="day-short">Ср</span></div>
                        <div class="week-day"><span class="day-full">Четверг</span><span class="day-short">Чт</span></div>
                        <div class="week-day"><span class="day-full">Пятница</span><span class="day-short">Пт</span></div>
                        <div class="week-day"><span class="day-full">Суббота</span><span class="day-short">Сб</span></div>
                        <div class="week-day"><span class="day-full">Воскресенье</span><span class="day-short">Вс</span></div>
                    </div>

                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>
            </div>
        </section>

        
    </main>
@endsection
