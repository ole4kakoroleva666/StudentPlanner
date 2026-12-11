<?php

namespace App\Http\Controllers;

use App\Models\DefaultScheduleLesson;
use App\Models\Homework;
use App\Models\ScheduleLesson;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar');
    }

    public function oneDay()
    {
        return view('calendarOneDay');
    }

    
    public function events(Request $request)
    {
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);

        $start = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $userId = Auth::id();

        $lessonsByDay = ScheduleLesson::where('user_id', $userId)
            ->get()
            ->groupBy('day_of_week');

        $defaultLessonsByDay = DefaultScheduleLesson::all()->groupBy('day_of_week');

        $homeworksByDate = Homework::where('user_id', $userId)
            ->whereBetween('deadline', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->groupBy(fn (Homework $hw) => $hw->deadline->format('Y-m-d'));

        $result = [];
        for ($d = 1; $d <= $start->daysInMonth; $d++) {
            $date = Carbon::createFromDate($year, $month, $d);
            $dateStr = $date->format('Y-m-d');
            
            $isoDay = $date->dayOfWeekIso;

            $dayLessons = $lessonsByDay->get($isoDay, collect());
            $lessonsCount = ($dayLessons->isNotEmpty()
                ? $dayLessons
                : $defaultLessonsByDay->get($isoDay, collect()))->count();
            $hwCount = $homeworksByDate->get($dateStr)?->count() ?? 0;

            $result[$dateStr] = [
                'lessons'  => $lessonsCount,
                'homework' => $hwCount,
            ];
        }

        return response()->json($result);
    }

    
    public function dayData(Request $request)
    {
        $dateStr = $request->query('date', now()->toDateString());
        $date = Carbon::parse($dateStr);
        $userId = Auth::id();
        $isoDay = $date->dayOfWeekIso;

        $lessons = ScheduleLesson::where('user_id', $userId)
            ->where('day_of_week', $isoDay)
            ->orderBy('time_range')
            ->get();

        if ($lessons->isEmpty()) {
            $lessons = DefaultScheduleLesson::where('day_of_week', $isoDay)
                ->orderBy('time_range')
                ->get();
        }

        $lessons = $lessons->map(fn ($lesson) => [
                'time'      => $lesson->time_range,
                'subject'   => $lesson->subject,
                'classroom' => $lesson->classroom ?: '—',
                'teacher'   => $lesson->teacher ?: '—',
            ]);

        $homeworks = Homework::where('user_id', $userId)
            ->whereDate('deadline', $date->toDateString())
            ->get()
            ->map(fn (Homework $hw) => [
                'id'      => $hw->id,
                'subject' => $hw->subject,
                'text'    => $hw->description,
            ]);

        $dayTasks = Task::where('user_id', $userId)
            ->whereDate('deadline', $date->toDateString())
            ->orderBy('id')
            ->get()
            ->map(fn (Task $t) => [
                'id'        => $t->id,
                'text'      => $t->title,
                'completed' => (bool) $t->is_completed,
            ]);

        return response()->json([
            'lessons'   => $lessons->values(),
            'homeworks' => $homeworks->values(),
            'tasks'     => $dayTasks->values(),
        ]);
    }

}
