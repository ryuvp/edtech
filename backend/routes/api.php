<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('exams', [ExamController::class, 'index']);
    Route::post('exams', [ExamController::class, 'store']);
    Route::get('exams/{id}', [ExamController::class, 'show']);
    Route::patch('exams/{id}', [ExamController::class, 'update']);
    Route::post('exams/{id}/generate', [ExamController::class, 'generate']);
    Route::post('exams/{id}/export', [ExamController::class, 'export']);
    Route::patch('questions/{id}', [QuestionController::class, 'update']);
    Route::patch('options/{id}', [OptionController::class, 'update']);
});
