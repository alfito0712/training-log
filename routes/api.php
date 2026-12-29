<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\TrainingController;
use App\Http\Controllers\Api\WeightTrainingController;

// API autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Informasi pengguna
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
        ]);
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // API Jadwal Latihan
    Route::get('/schedules', [ScheduleController::class, 'index']);
    Route::post('/schedules', [ScheduleController::class, 'store']);
    Route::get('/schedules/{id}', [ScheduleController::class, 'show']);
    Route::put('/schedules/{id}', [ScheduleController::class, 'update']);
    Route::patch('/schedules/{id}', [ScheduleController::class, 'update']);
    Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy']);
    Route::patch('/schedules/{id}/complete', [ScheduleController::class, 'complete']);
    // API Riwayat Latihan
Route::get('/trainings', [TrainingController::class, 'index']);
Route::post('/trainings', [TrainingController::class, 'store']);
Route::get('/trainings/{id}', [TrainingController::class, 'show']);
Route::put('/trainings/{id}', [TrainingController::class, 'update']);
Route::patch('/trainings/{id}', [TrainingController::class, 'update']);
Route::delete('/trainings/{id}', [TrainingController::class, 'destroy']);
// API Latihan Beban
Route::get('/weight-trainings', [WeightTrainingController::class, 'index']);
Route::post('/weight-trainings', [WeightTrainingController::class, 'store']);
Route::get('/weight-trainings/{id}', [WeightTrainingController::class, 'show']);
Route::put('/weight-trainings/{id}', [WeightTrainingController::class, 'update']);
Route::patch('/weight-trainings/{id}', [WeightTrainingController::class, 'update']);
Route::delete('/weight-trainings/{id}', [WeightTrainingController::class, 'destroy']);

});