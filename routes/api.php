<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    // Authentication routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Game routes
    Route::post('/spin', [GameController::class, 'spin']);
    Route::get('/spins', [GameController::class, 'getSpins']);
    Route::get('/transactions', [GameController::class, 'getTransactions']);
    Route::get('/game-settings', [GameController::class, 'getGameSettings']);
    Route::get('/user-profile', [GameController::class, 'getUserProfile']);
    
    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'getUsers']);
        Route::get('/admin/spins', [AdminController::class, 'getSpins']);
        Route::get('/admin/transactions', [AdminController::class, 'getTransactions']);
        Route::post('/admin/adjust-balance', [AdminController::class, 'adjustUserBalance']);
        Route::post('/admin/game-settings', [AdminController::class, 'updateGameSettings']);
        Route::get('/admin/stats', [AdminController::class, 'getGameStats']);
        Route::post('/admin/create-admin', [AdminController::class, 'createAdmin']);
    });
});
