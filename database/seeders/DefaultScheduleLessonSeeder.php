<?php

namespace Database\Seeders;

use App\Models\DefaultScheduleLesson;
use Illuminate\Database\Seeder;

class DefaultScheduleLessonSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            ['time' => '08:30 — 10:05', 'subject' => 'Обеспечение безопасности веб-приложений', 'classroom' => '2-204', 'teacher' => 'Бушуева Ангелина Юрьевна'],
            ['time' => '10:15 — 11:50', 'subject' => 'Проектирование и разработка веб-приложений', 'classroom' => '1-306', 'teacher' => 'Евдокимов Алексей Евгеньевич'],
            ['time' => '14:15 — 15:50', 'subject' => 'Проектирование и разработка интерфейсов пользователя', 'classroom' => '2-110', 'teacher' => 'Гунько Григорий Александрович'],
        ];

        DefaultScheduleLesson::query()->delete();

        foreach (range(1, 6) as $dayOfWeek) {
            foreach ($lessons as $lesson) {
                DefaultScheduleLesson::create([
                    'day_of_week' => $dayOfWeek,
                    'time_range' => $lesson['time'],
                    'subject' => $lesson['subject'],
                    'classroom' => $lesson['classroom'],
                    'teacher' => $lesson['teacher'],
                ]);
            }
        }
    }
}
