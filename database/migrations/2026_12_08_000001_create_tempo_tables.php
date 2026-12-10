<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('employee');
            $t->string('employee_id')->unique()->nullable();
            $t->string('department')->default('Marketing');
            $t->time('target_time')->default('07:45:00');
            $t->unsignedSmallInteger('preparation_minutes')->default(30);
            $t->boolean('reminder_enabled')->default(true);
        });
        Schema::create('attendances', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('date'); $t->time('arrival_time')->nullable();
            $t->time('target_time')->default('07:45:00');
            $t->string('status'); $t->timestamps(); $t->unique(['user_id', 'date']);
        });
        Schema::create('reflections', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('week_start'); $t->string('reason'); $t->text('notes')->nullable();
            $t->unsignedTinyInteger('effort'); $t->timestamps(); $t->unique(['user_id', 'week_start']);
        });
        Schema::create('improvement_plans', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('week_start'); $t->json('actions'); $t->text('notes')->nullable();
            $t->timestamps(); $t->unique(['user_id', 'week_start']);
        });
        Schema::create('learning_progress', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('lesson'); $t->timestamps(); $t->unique(['user_id', 'lesson']);
        });
        Schema::create('daily_checklists', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('date'); $t->json('items'); $t->timestamps(); $t->unique(['user_id', 'date']);
        });
    }
    public function down(): void
    {
        foreach (['daily_checklists', 'learning_progress', 'improvement_plans', 'reflections', 'attendances'] as $table) Schema::dropIfExists($table);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'employee_id', 'department', 'target_time', 'preparation_minutes', 'reminder_enabled']));
    }
};
