<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefaultScheduleLesson extends Model
{
    protected $fillable = [
        'day_of_week',
        'time_range',
        'subject',
        'classroom',
        'teacher',
    ];
}
