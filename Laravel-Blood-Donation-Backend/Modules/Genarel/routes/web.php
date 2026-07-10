<?php

use Illuminate\Support\Facades\Route;
use Modules\Genarel\Http\Controllers\LocationController;
use Modules\Genarel\Http\Controllers\BloodRequestController;
use Modules\Genarel\Http\Controllers\HeroSliderController;
use Modules\Genarel\Http\Controllers\ReminderCategoryController;
use Modules\Genarel\Http\Controllers\EmergencyController;
use Modules\Genarel\Http\Controllers\AppUpdateController;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;

// Location Management Routes
Route::middleware(['auth', SuperAdminMiddleware::class])->group(function () {
    // Zilas
    Route::get('/locations/zilas', [LocationController::class, 'zilas'])->name('locations.zilas');
    Route::get('/locations/zilas/create', [LocationController::class, 'createZila'])->name('locations.create-zila');
    Route::post('/locations/zilas/store', [LocationController::class, 'storeZila'])->name('locations.store-zila');

    // Upazilas
    Route::get('/locations/upazilas', [LocationController::class, 'upazilas'])->name('locations.upazilas');
    Route::get('/locations/upazilas/create', [LocationController::class, 'createUpazila'])->name('locations.create-upazila');
    Route::post('/locations/upazilas/store', [LocationController::class, 'storeUpazila'])->name('locations.store-upazila');

    // Blood Requests
    Route::get('/blood-requests', [BloodRequestController::class, 'indexWeb'])->name('blood-requests.index');
    Route::get('/blood-requests/create', [BloodRequestController::class, 'createWeb'])->name('blood-requests.create');
    Route::post('/blood-requests/store', [BloodRequestController::class, 'storeWeb'])->name('blood-requests.store');
    Route::get('/blood-requests/{id}/edit', [BloodRequestController::class, 'editWeb'])->name('blood-requests.edit');
    Route::put('/blood-requests/{id}', [BloodRequestController::class, 'updateWeb'])->name('blood-requests.update');
    Route::delete('/blood-requests/{id}', [BloodRequestController::class, 'destroyWeb'])->name('blood-requests.destroy');
    Route::post('/blood-requests/{id}/update-status', [BloodRequestController::class, 'updateStatus'])->name('blood-requests.update-status');

    // Hero Sliders
    Route::get('/hero-sliders', [HeroSliderController::class, 'index'])->name('hero-sliders.index');
    Route::get('/hero-sliders/create', [HeroSliderController::class, 'create'])->name('hero-sliders.create');
    Route::post('/hero-sliders/store', [HeroSliderController::class, 'store'])->name('hero-sliders.store');
    Route::get('/hero-sliders/{id}/edit', [HeroSliderController::class, 'edit'])->name('hero-sliders.edit');
    Route::put('/hero-sliders/{id}', [HeroSliderController::class, 'update'])->name('hero-sliders.update');
    Route::delete('/hero-sliders/{id}', [HeroSliderController::class, 'destroy'])->name('hero-sliders.destroy');

    // Lightweight JSON for dependent dropdowns in dashboard
    Route::get('/locations/api/zilas', [LocationController::class, 'api_zilas'])->name('locations.api.zilas');
    Route::get('/locations/api/zilas/{zila_id}/upazilas', [LocationController::class, 'api_upazilas'])->name('locations.api.zila-upazilas');

    // Reminder Categories
    Route::get('/reminder-categories', [ReminderCategoryController::class, 'index'])->name('genarel.reminder-categories.index');
    Route::get('/reminder-categories/create', [ReminderCategoryController::class, 'create'])->name('genarel.reminder-categories.create');
    Route::post('/reminder-categories/store', [ReminderCategoryController::class, 'store'])->name('genarel.reminder-categories.store');
    Route::get('/reminder-categories/{id}/edit', [ReminderCategoryController::class, 'edit'])->name('genarel.reminder-categories.edit');
    Route::put('/reminder-categories/{id}', [ReminderCategoryController::class, 'update'])->name('genarel.reminder-categories.update');
    Route::delete('/reminder-categories/{id}', [ReminderCategoryController::class, 'destroy'])->name('genarel.reminder-categories.destroy');

    // Emergency Contacts
    Route::get('/emergencies', [EmergencyController::class, 'index'])->name('emergencies.index');
    Route::get('/emergencies/create', [EmergencyController::class, 'create'])->name('emergencies.create');
    Route::post('/emergencies/store', [EmergencyController::class, 'store'])->name('emergencies.store');
    Route::get('/emergencies/{id}/edit', [EmergencyController::class, 'edit'])->name('emergencies.edit');
    Route::put('/emergencies/{id}', [EmergencyController::class, 'update'])->name('emergencies.update');
    Route::delete('/emergencies/{id}', [EmergencyController::class, 'destroy'])->name('emergencies.destroy');

    // App Versions (APK Management)
    Route::get('/app-versions', [AppUpdateController::class, 'index'])->name('app-versions.index');
    Route::get('/app-versions/create', [AppUpdateController::class, 'create'])->name('app-versions.create');
    Route::post('/app-versions/store', [AppUpdateController::class, 'store'])->name('app-versions.store');
    Route::get('/app-versions/{id}/edit', [AppUpdateController::class, 'edit'])->name('app-versions.edit');
    Route::put('/app-versions/{id}', [AppUpdateController::class, 'update'])->name('app-versions.update');
    Route::delete('/app-versions/{id}', [AppUpdateController::class, 'destroy'])->name('app-versions.destroy');
});
