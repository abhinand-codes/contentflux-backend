<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\BlogController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\User\BlogFeedController;
use App\Http\Controllers\Api\User\BlogViewController;

/*
|--------------------------------------------------------------------------
| Public Auth Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function () {
        return auth()->user()->load('role');
    });

    /*
    |-------------------------
    | User Routes
    |-------------------------
    */
    Route::middleware('role:user')->group(function () {
        Route::get('/user-only', fn () => ['ok' => true]);

        Route::get('/user/unseen-blogs', [BlogFeedController::class, 'unseen']);
        Route::get('/user/seen-blogs', [BlogFeedController::class, 'seen']);

        Route::get('/blogs/{blog}', [BlogViewController::class, 'show']);
        Route::post('/blogs/{blog}/view', [BlogViewController::class, 'store']);
    });

    /*
    |-------------------------
    | Admin Routes
    |-------------------------
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin-only', fn () => ['ok' => true]);

        Route::prefix('admin')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'dashboard']);
            
            Route::get('/blogs', [BlogController::class, 'index']);
            Route::post('/blogs', [BlogController::class, 'store']);
            Route::get('/blogs/{blog}', [BlogController::class, 'show']);
            Route::put('/blogs/{blog}', [BlogController::class, 'update']);
            Route::patch('/blogs/{blog}/status', [BlogController::class, 'toggleStatus']);
            Route::delete('/blogs/{blog}', [BlogController::class, 'destroy']);
        });
    });
});
