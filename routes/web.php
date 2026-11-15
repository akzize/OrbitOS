<?php

use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskFocusController;
use App\Http\Controllers\TodayController;
use Illuminate\Support\Facades\Route;

Route::pattern('date', '\d{4}-\d{2}-\d{2}');

Route::redirect('/', '/today')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::get('today', TodayController::class)->name('today');
    Route::get('inbox', InboxController::class)->name('inbox');

    Route::get('reports/{date}', [DailyReportController::class, 'show'])->name('reports.show');
    Route::patch('reports/{date}', [DailyReportController::class, 'update'])->name('reports.update');

    Route::post('spaces', [SpaceController::class, 'store'])->name('spaces.store');
    Route::get('s/{space}', [SpaceController::class, 'show'])->name('spaces.show');

    Route::post('s/{space}/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('p/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::post('tasks/{task}/focus', TaskFocusController::class)->name('tasks.focus');
});

require __DIR__.'/settings.php';
