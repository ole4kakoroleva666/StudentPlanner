import './header.js';

function initSchedule() {
    const scheduleCardsEl = document.getElementById('scheduleCards');
    const weekDateRangeEl = document.getElementById('weekDateRange');
    const prevWeekBtn = document.getElementById('prevWeekBtn');
    const nextWeekBtn = document.getElementById('nextWeekBtn');
    const lessonsDataEl = document.getElementById('schedule-lessons');

    if (!scheduleCardsEl || !weekDateRangeEl || !prevWeekBtn || !nextWeekBtn || !lessonsDataEl) return;

    const icons = {
        time: scheduleCardsEl.dataset.timeIcon || '/media/time.svg',
        books: scheduleCardsEl.dataset.booksIcon || '/media/books.svg',
        classroom: scheduleCardsEl.dataset.classroomIcon || '/media/chool.svg',
        teacher: scheduleCardsEl.dataset.teacherIcon || '/media/teacher.svg',
    };

    let lessons = [];
    try {
        lessons = JSON.parse(lessonsDataEl.textContent || '[]');
    } catch {
        scheduleCardsEl.textContent = 'Не удалось загрузить расписание.';
        return;
    }

    const weekDays = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота'];
    let weekOffset = 0;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[char]);
    }

    function dateLabel(date, options) {
        return new Intl.DateTimeFormat('ru-RU', options).format(date);
    }

    function renderWeek() {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const monday = new Date(today);
        monday.setDate(today.getDate() - ((today.getDay() + 6) % 7) + weekOffset * 7);
        const saturday = new Date(monday);
        saturday.setDate(monday.getDate() + 5);

        weekDateRangeEl.textContent = `с ${dateLabel(monday, { day: '2-digit', month: '2-digit' })} по ${dateLabel(saturday, { day: '2-digit', month: '2-digit' })}`;

        const cards = weekDays.map((name, index) => {
            const date = new Date(monday);
            date.setDate(monday.getDate() + index);
            const dayLessons = lessons.filter((lesson) => Number(lesson.day_of_week) === index + 1);
            const lessonHtml = dayLessons.length
                ? dayLessons.map((lesson) => `
                    <div class="lesson">
                        <div class="time"><img class="icons" src="${icons.time}" alt=""><p>Время: ${escapeHtml(lesson.time)}</p></div>
                        <div class="subject"><img class="icons" src="${icons.books}" alt=""><p>Предмет: ${escapeHtml(lesson.subject)}</p></div>
                        <div class="classroom"><img class="icons" src="${icons.classroom}" alt=""><p>Аудитория: ${escapeHtml(lesson.classroom || '—')}</p></div>
                        <div class="teacher"><img class="icons" src="${icons.teacher}" alt=""><p>Преподаватель: ${escapeHtml(lesson.teacher || '—')}</p></div>
                    </div>
                `).join('')
                : '<div class="no-lessons"><p>Пар нет</p></div>';

            return `
                <div class="day-card">
                    <div class="day-header">
                        <h3>${name}</h3>
                        <p class="date">${dateLabel(date, { day: 'numeric', month: 'long' })}</p>
                    </div>
                    <div class="day-lessons">${lessonHtml}</div>
                </div>
            `;
        });

        scheduleCardsEl.innerHTML = cards.join('');
    }

    prevWeekBtn.addEventListener('click', () => {
        weekOffset -= 1;
        renderWeek();
    });

    nextWeekBtn.addEventListener('click', () => {
        weekOffset += 1;
        renderWeek();
    });

    renderWeek();
}

initSchedule();
