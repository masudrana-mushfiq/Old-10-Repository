<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\AuthController;
use Modules\User\Http\Controllers\ProfileController;
use Modules\User\Http\Controllers\NotificationController;
use Modules\Admin\Http\Controllers\OrganizationApiController;
use Modules\Genarel\Http\Controllers\UserController;

Route::post('/v1/register', [AuthController::class, 'store']); // Create user API
Route::get('/user-by-ip', [AuthController::class, 'getUserByRequestIp']);

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    // Forget Password routes
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('otp-verify', [AuthController::class, 'validateOtp']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware(['auth:sanctum'])->prefix('v1/auth')->group(function () {
    Route::get('/user', [AuthController::class, 'getUser'])->name('getUser');
    Route::put('/user/update', [AuthController::class, 'update']);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/update-password', [AuthController::class, 'updatePassword']);
});

// Unified Profile API - Works for all user types (donor, admin, normal-user)
Route::middleware(['auth:sanctum'])->prefix('v1/profile')->group(function () {
    Route::get('/', [ProfileController::class, 'getProfile'])->name('profile.get');
    Route::put('/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/update', [ProfileController::class, 'updateProfile'])->name('profile.update.patch');
});

// Notifications API - Requires authentication
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);

    Route::get('user/{id}', [AuthController::class, 'getUserDetails']);
    Route::get('users/by-upazila', [AuthController::class, 'getUsersByUpazila']);

    Route::post('/send-notification-to-user', [NotificationController::class, 'sendToUser']);
});

// Organizations API - Requires authentication
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('/organizations', [OrganizationApiController::class, 'index']);

    Route::get('/organizations/{id}', [OrganizationApiController::class, 'show']);
});

Route::get('/users/{userId}/fcm-token', [UserController::class, 'getFcmToken']);
