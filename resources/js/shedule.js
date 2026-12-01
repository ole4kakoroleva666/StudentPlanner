import './header.js';

function initSchedule() {
    const scheduleCardsEl = document.getElementById('scheduleCards');
    const weekDateRangeEl = document.getElementById('weekDateRange');
    const prevWeekBtn = document.getElementById('prevWeekBtn');
    const nextWeekBtn = document.getElementById('nextWeekBtn');

    if (!scheduleCardsEl || !weekDateRangeEl || !prevWeekBtn || !nextWeekBtn) return;

    const ICONS = {
        time: scheduleCardsEl.dataset.timeIcon || '/media/time.svg',
        books: scheduleCardsEl.dataset.booksIcon || '/media/books.svg',
        classroom: scheduleCardsEl.dataset.classroomIcon || '/media/chool.svg',
        teacher: scheduleCardsEl.dataset.teacherIcon || '/media/teacher.svg',
    };

    const weeks = [
        {
            dateRange: 'с 16.11 по 22.11',
            days: [
                {
                    day: 'Понедельник',
                    date: '16 ноября',
                    lessons: [
                        { time: '14:15 – 15:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '16:10 – 17:45', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '17:55 – 19:30', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                },
                {
                    day: 'Вторник',
                    date: '17 ноября',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '12:30 – 14:05', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '14:15 – 15:50', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                },
                {
                    day: 'Среда',
                    date: '18 ноября',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '12:30 – 14:05', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '14:15 – 15:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Четверг',
                    date: '19 ноября',
                    lessons: [
                        { time: '14:15 – 15:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '16:10 – 17:45', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '17:55 – 19:30', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' }
                    ]
                },
                {
                    day: 'Пятница',
                    date: '20 ноября',
                    lessons: [
                        { time: '08:30 – 10:05', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '10:15 – 11:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '12:30 – 14:05', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Суббота',
                    date: '21 ноября',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '12:30 – 14:05', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                }
            ]
        },
        {
            dateRange: 'с 23.11 по 29.11',
            days: [
                {
                    day: 'Понедельник',
                    date: '23 ноября',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '12:30 – 14:05', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' }
                    ]
                },
                {
                    day: 'Вторник',
                    date: '24 ноября',
                    lessons: [
                        { time: '12:30 – 14:05', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '14:15 – 15:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '16:10 – 17:45', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Среда',
                    date: '25 ноября',
                    lessons: [
                        { time: '08:30 – 10:05', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '10:15 – 11:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Четверг',
                    date: '26 ноября',
                    lessons: [
                        { time: '12:30 – 14:05', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '14:15 – 15:50', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '16:10 – 17:45', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' }
                    ]
                },
                {
                    day: 'Пятница',
                    date: '27 ноября',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '12:30 – 14:05', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Суббота',
                    date: '28 ноября',
                    lessons: []
                }
            ]
        },
        {
            dateRange: 'с 30.11 по 06.12',
            days: [
                {
                    day: 'Понедельник',
                    date: '30 ноября',
                    lessons: [
                        { time: '14:15 – 15:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '16:10 – 17:45', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '17:55 – 19:30', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                },
                {
                    day: 'Вторник',
                    date: '1 декабря',
                    lessons: [
                        { time: '08:30 – 10:05', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '10:15 – 11:50', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                },
                {
                    day: 'Среда',
                    date: '2 декабря',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '12:30 – 14:05', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' },
                        { time: '14:15 – 15:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                },
                {
                    day: 'Четверг',
                    date: '3 декабря',
                    lessons: [
                        { time: '12:30 – 14:05', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '14:15 – 15:50', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' }
                    ]
                },
                {
                    day: 'Пятница',
                    date: '4 декабря',
                    lessons: [
                        { time: '10:15 – 11:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '12:30 – 14:05', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' },
                        { time: '14:15 – 15:50', subject: 'Стандартизация', classroom: '2-204', teacher: 'Сухорукова' }
                    ]
                },
                {
                    day: 'Суббота',
                    date: '5 декабря',
                    lessons: [
                        { time: '08:30 – 10:05', subject: 'ПИРВП', classroom: '1-306', teacher: 'Евдокимов' },
                        { time: '10:15 – 11:50', subject: 'ОВБП', classroom: '3-102', teacher: 'Бушуева' }
                    ]
                }
            ]
        }
    ];

    let currentWeekIndex = 0;

    function renderWeek(index) {
        const data = weeks[index];
        if (!data) return;

        weekDateRangeEl.textContent = data.dateRange;

        let html = '';
        data.days.forEach((day) => {
            let lessonsHtml = '';
            if (day.lessons && day.lessons.length > 0) {
                day.lessons.forEach((l) => {
                    lessonsHtml += `
                        <div class="lesson">
                            <div class="time">
                                <img class="icons" src="${ICONS.time}" alt="time" />
                                <p>Время: ${l.time}</p>
                            </div>
                            <div class="subject">
                                <img class="icons" src="${ICONS.books}" alt="subject" />
                                <p>Предмет: ${l.subject}</p>
                            </div>
                            <div class="classroom">
                                <img class="icons" src="${ICONS.classroom}" alt="classroom" />
                                <p>Аудитория: ${l.classroom}</p>
                            </div>
                            <div class="teacher">
                                <img class="icons" src="${ICONS.teacher}" alt="teacher" />
                                <p>Преподаватель: ${l.teacher}</p>
                            </div>
                        </div>
                    `;
                });
            } else {
                lessonsHtml = `
                    <div class="no-lessons">
                        <p>Пар нет</p>
                    </div>
                `;
            }

            html += `
                <div class="day-card">
                    <div class="day-header">
                        <h3>${day.day}</h3>
                        <p class="date">${day.date}</p>
                    </div>
                    <div class="day-lessons">
                        ${lessonsHtml}
                    </div>
                </div>
            `;
        });

        scheduleCardsEl.innerHTML = html;
    }

    renderWeek(currentWeekIndex);

    prevWeekBtn.addEventListener('click', () => {
        currentWeekIndex = (currentWeekIndex - 1 + weeks.length) % weeks.length;
        renderWeek(currentWeekIndex);
    });

    nextWeekBtn.addEventListener('click', () => {
        currentWeekIndex = (currentWeekIndex + 1) % weeks.length;
        renderWeek(currentWeekIndex);
    });
}

initSchedule();
