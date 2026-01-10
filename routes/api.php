<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Api\Auth\AuthController;

// Auth
Route::post('/login',[AuthController::class,'login']);
Route::post('/register',[AuthController::class,'register']);
Route::middleware('auth:sanctum')->post('logout',[AuthController::class,'logOut']);
Route::middleware('auth:sanctum')->post('logout-all',[AuthController::class,'logOutAll']);
Route::middleware('auth:sanctum')->delete('delete-account',[AuthController::class,'deleteAccount']);
Route::middleware('auth:sanctum')->post('update-account',[AuthController::class,'update']);

Route::middleware('auth:sanctum')->group(function () {

    // Get all tasks
    Route::get('/tasks', [TaskController::class, 'index']);

    // Show task
    Route::get('/tasks/{id}', [TaskController::class, 'show']);

    // Add task
    Route::post('/tasks', [TaskController::class, 'store']);

    // Edit task
    Route::put('/tasks/{id}', [TaskController::class, 'update']);

    // Delete task
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    // Toggle task completion
    Route::patch('/tasks/{task}/toggle-complete', [TaskController::class, 'toggleComplete']);

    // Get completed tasks
    Route::get('/tasks/completed', [TaskController::class, 'completedTasks']);
});