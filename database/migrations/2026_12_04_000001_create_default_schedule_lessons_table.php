<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('default_schedule_lessons', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_of_week');
            $table->string('time_range', 50);
            $table->string('subject', 150);
            $table->string('classroom', 50)->nullable();
            $table->string('teacher', 120)->nullable();
            $table->timestamps();
            $table->unique(['day_of_week', 'time_range', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('default_schedule_lessons');
    }
};
