<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AdminController;

Route::prefix('v1')->group(function () {

    // --- PUBLIC AUTH API ---
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    // --- PROTECTED USER API ---
    Route::middleware(['token.auth'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('profile', fn() => auth()->user());
    });

    // --- ADMIN API ---
    Route::middleware(['token.auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::post('users', [AdminController::class, 'store']); // создание админов
        Route::get('users', [AdminController::class, 'index']);  // список пользователей
    });

});