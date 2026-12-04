<?php

namespace Database\Seeders;

use App\Models\DefaultScheduleLesson;
use Illuminate\Database\Seeder;

class DefaultScheduleLessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            ['time' => '08:30 — 10:05', 'subject' => 'Математический анализ', 'classroom' => '2-204', 'teacher' => 'Иванова Ольга Сергеевна'],
            ['time' => '10:15 — 11:50', 'subject' => 'Проектирование и разработка интерфейсов', 'classroom' => '1-306', 'teacher' => 'Гунько Григорий Александрович'],
            ['time' => '12:30 — 14:05', 'subject' => 'Базы данных', 'classroom' => '3-102', 'teacher' => 'Смирнов Алексей Викторович'],
            ['time' => '14:15 — 15:50', 'subject' => 'Компьютерные сети', 'classroom' => '2-110', 'teacher' => 'Кузнецов Дмитрий Павлович'],
        ];

        foreach (range(1, 6) as $dayOfWeek) {
            foreach ($lessons as $lesson) {
                DefaultScheduleLesson::updateOrCreate(
                    [
                        'day_of_week' => $dayOfWeek,
                        'time_range' => $lesson['time'],
                        'subject' => $lesson['subject'],
                    ],
                    [
                        'classroom' => $lesson['classroom'],
                        'teacher' => $lesson['teacher'],
                    ]
                );
            }
        }
    }
}
