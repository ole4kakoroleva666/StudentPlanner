@extends('main')


@section('assets')
@vite(['resources/css/shedule.css', 'resources/js/shedule.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">
                <div class="title">
                    <a href="/">
                        <img src="{{ asset('media/back.svg') }}" alt="back">
                    </a>
                    <p>Расписание</p>
                </div>

                <div class="week-date-container">
                    <button type="button" class="arrow-btn prev-btn" id="prevWeekBtn" title="Предыдущая неделя" aria-label="Предыдущая неделя">‹</button>
                    <p class="week-date-range" id="weekDateRange">с 16.11 по 22.11</p>
                    <button type="button" class="arrow-btn next-btn" id="nextWeekBtn" title="Следующая неделя" aria-label="Следующая неделя">›</button>
                </div>

                <div class="schedule-container">
                    <script id="schedule-lessons" type="application/json">@json($lessons)</script>
                    <div class="all-card"
                         id="scheduleCards"
                         data-time-icon="{{ asset('media/time.svg') }}"
                         data-books-icon="{{ asset('media/books.svg') }}"
                         data-classroom-icon="{{ asset('media/chool.svg') }}"
                         data-teacher-icon="{{ asset('media/teacher.svg') }}">
                    </div>
                </div>
            </div>
        </section>

        
    </main>
@endsection
