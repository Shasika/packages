<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use Illuminate\Support\Facades\Route;

// Admin auth routes
Route::prefix('admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('user', [AdminAuthController::class, 'user']);

        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index']);

        // User management routes
        Route::get('users', [AdminUserController::class, 'index']);
        Route::get('users/{id}', [AdminUserController::class, 'show']);
        Route::put('users/{id}/approve', [AdminUserController::class, 'approve']);
        Route::put('users/{id}/deactivate', [AdminUserController::class, 'deactivate']);
        Route::put('users/{id}/activate', [AdminUserController::class, 'activate']);

        // Admin management routes
        Route::get('admins', [AdminController::class, 'index']);
        Route::post('admins', [AdminController::class, 'store']);
        Route::put('admins/{id}/deactivate', [AdminController::class, 'deactivate']);
        Route::put('admins/{id}/activate', [AdminController::class, 'activate']);
        Route::delete('admins/{id}', [AdminController::class, 'destroy']);

        // Profile routes
        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);
        Route::put('profile/password', [ProfileController::class, 'updatePassword']);
    });
});

// Client auth routes
Route::prefix('client')->group(function () {
    Route::post('login', [ClientAuthController::class, 'login']);
    Route::post('register', [ClientAuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [ClientAuthController::class, 'logout']);
        Route::get('user', [ClientAuthController::class, 'user']);

        // Profile routes
        Route::get('profile', [ClientProfileController::class, 'show']);
        Route::put('profile', [ClientProfileController::class, 'update']);
        Route::put('profile/password', [ClientProfileController::class, 'updatePassword']);
    });
});
