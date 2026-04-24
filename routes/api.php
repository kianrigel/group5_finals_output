<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AnalyticsController;

// Public route - no auth needed - this is how you get your OAuth keys
Route::post('/oauth/register', [OAuthController::class, 'register']);

// All routes below this require valid OAuth 1.0 authentication
Route::middleware('oauth')->group(function () {

    // Users - CRUD
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Users - Relationship queries
    Route::get('/users/{id}/tasks', [UserController::class, 'tasks']);
    Route::get('/users/{id}/projects', [UserController::class, 'projects']);

    // Projects - CRUD
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{id}', [ProjectController::class, 'show']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{id}', [ProjectController::class, 'update']);
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

    // Projects - Relationship queries
    Route::get('/projects/{id}/tasks', [ProjectController::class, 'tasks']);

    // Tasks - CRUD
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{id}', [TaskController::class, 'update']);
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    // Analytics
    Route::get('/analytics/tasks-per-user', [AnalyticsController::class, 'tasksPerUser']);
    Route::get('/analytics/task-status', [AnalyticsController::class, 'taskStatus']);
    Route::get('/analytics/tasks-per-project', [AnalyticsController::class, 'tasksPerProject']);
});