<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\CommentController;

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{id}', [ProjectController::class, 'show']);
    Route::get('/projects/{id}/comments', [CommentController::class, 'index']);
});

Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/projects/{id}/comments', [CommentController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'throttle:10,1'])->group(function () {
    Route::patch('/projects/{id}', [ProjectController::class, 'update']);
    Route::post('/projects/{id}/thumbnail', [ProjectController::class, 'updateThumbnail']);
});
