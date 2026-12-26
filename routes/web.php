<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrainingInsightController;
use App\Http\Controllers\WeightTrainingController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Training Insight
Route::get('/training-insight', [TrainingInsightController::class, 'index'])
    ->name('insights.index');

// Update Weekly Mileage Goal
Route::patch('/dashboard/weekly-goal', [DashboardController::class, 'updateWeeklyGoal'])
    ->middleware(['auth'])
    ->name('dashboard.weekly-goal');

// Route yang membutuhkan login
Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Training
    Route::resource('trainings', TrainingController::class);

    // Running Schedule
    Route::get('/schedules', [ScheduleController::class, 'index'])
        ->name('schedules.index');

    Route::get('/schedules/create', [ScheduleController::class, 'create'])
        ->name('schedules.create');

    Route::post('/schedules', [ScheduleController::class, 'store'])
        ->name('schedules.store');

        Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])
         ->name('schedules.edit');

     Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])
         ->name('schedules.update');

    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])
        ->name('schedules.destroy');

    Route::patch('/schedules/{schedule}/complete', [ScheduleController::class, 'complete'])
        ->name('schedules.complete');

    // Weight Training Routes
Route::resource('weight-trainings', WeightTrainingController::class);
});

// Breeze Authentication
require __DIR__.'/auth.php';
