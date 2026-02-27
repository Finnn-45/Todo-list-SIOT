<?php

use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index'])->name('home');
Route::post('/tasks', [TaskController::class, 'store']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
Route::patch('/tasks/{id}', [TaskController::class, 'update']);
Route::post('/tasks/reset', [TaskController::class, 'resetForm'])->name('tasks.reset');