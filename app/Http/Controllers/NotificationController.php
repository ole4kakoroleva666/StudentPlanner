<?php

namespace App\Http\Controllers;

use App\Models\Homework;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $userId = Auth::id();

        $classify = function (Carbon $deadline) use ($today): array {
            if ($deadline->lt($today)) {
                return ['overdue', 'Просрочено'];
            }
            if ($deadline->equalTo($today)) {
                return ['today', 'Дедлайн сегодня'];
            }
            return ['tomorrow', 'Дедлайн завтра'];
        };

        $taskNotifications = Task::where('user_id', $userId)
            ->where('is_completed', false)
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<=', $tomorrow)
            ->get()
            ->map(function (Task $task) use ($classify) {
                $deadline = Carbon::parse($task->deadline)->startOfDay();
                [$status, $label] = $classify($deadline);

                return [
                    'key'          => 'task_' . $task->id . '_' . $deadline->format('Y-m-d'),
                    'title'        => $task->title,
                    'label'        => $label,
                    'status'       => $status,
                    'deadline'     => $deadline->format('d.m.Y'),
                    'deadline_ts'  => $deadline->timestamp,
                    'url'          => '/task',
                ];
            });

        $hwNotifications = Homework::where('user_id', $userId)
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<=', $tomorrow)
            ->get()
            ->map(function (Homework $hw) use ($classify) {
                $deadline = Carbon::parse($hw->deadline)->startOfDay();
                [$status, $label] = $classify($deadline);

                return [
                    'key'          => 'hw_' . $hw->id . '_' . $deadline->format('Y-m-d'),
                    'title'        => 'ДЗ (' . $hw->subject . '): ' . $hw->description,
                    'label'        => $label,
                    'status'       => $status,
                    'deadline'     => $deadline->format('d.m.Y'),
                    'deadline_ts'  => $deadline->timestamp,
                    'url'          => '/homework',
                ];
            });

        $notifications = $taskNotifications
            ->concat($hwNotifications)
            ->sortBy('deadline_ts')
            ->take(20)
            ->map(function (array $item) {
                unset($item['deadline_ts']);
                return $item;
            })
            ->values();

        return response()->json([
            'notifications' => $notifications,
        ]);
    }
}
