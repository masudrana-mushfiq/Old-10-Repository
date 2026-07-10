<?php

use Illuminate\Support\Facades\Route;
use Modules\Genarel\Http\Controllers\LocationController;
use Modules\Genarel\Http\Controllers\BloodRequestController;
use Modules\Genarel\Http\Controllers\HeroSliderController;
use Modules\Genarel\Http\Controllers\EmergencyController;
use Modules\Genarel\Http\Controllers\StatisticsController;
use Modules\Genarel\Http\Controllers\AppUpdateController;
use Modules\Genarel\Http\Controllers\NewsfeedController;


// Location routes
Route::middleware(['api.key'])->group(function () {
    Route::post('/public/zilas', [LocationController::class, 'api_zilas']);
    Route::post('/public/zilas/{zila_id}/upazilas', [LocationController::class, 'api_upazilas']);
});
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    // Create new blood request
    Route::post('/blood-requests', [BloodRequestController::class, 'store']);

    // Get all blood requests (for admin or user)
    Route::get('/blood-requests', [BloodRequestController::class, 'index']);

    // Get blood requests by status (Admin and Donor only)
    Route::get('/blood-requests/by-status', [BloodRequestController::class, 'getByStatus']);

    // Update blood request status
    Route::put('/blood-requests/{id}/status', [BloodRequestController::class, 'updateStatusApi']);

    // Forward blood request to upazilas (Admin only)
    Route::post('/blood-requests/{id}/forward', [BloodRequestController::class, 'forward']);

    // Hero Slider API - Requires authentication, shows sliders based on user's location (zila/upazila) and global sliders
    Route::get('/hero-sliders/images', [HeroSliderController::class, 'getAllImages']);

    // Emergency Contacts API - Requires authentication
    Route::get('/emergencies', [EmergencyController::class, 'getByUserUpazila']);
    Route::post('/emergencies', [EmergencyController::class, 'storeApi']);

    // Statistics API - Requires authentication
    Route::get('/statistics', [StatisticsController::class, 'getStatistics']);

    // Newsfeed API - Requires authentication (only for getting newsfeed, use /donations/{id}/like and /donations/{id}/comment for interactions)
    Route::get('/newsfeed', [NewsfeedController::class, 'index']);
});

// Public app update check (no authentication required)
Route::post('/public/app/check-update', [AppUpdateController::class, 'checkUpdate']);

// App Update API - Public (no authentication required)
Route::prefix('v1')->group(function () {
    Route::post('/app/check-update', [AppUpdateController::class, 'checkUpdate']);
    Route::get('/app/versions', [AppUpdateController::class, 'getAllVersions']);
    Route::post('/app/versions', [AppUpdateController::class, 'createVersion']);
    Route::put('/app/versions/{id}', [AppUpdateController::class, 'updateVersion']);
});
