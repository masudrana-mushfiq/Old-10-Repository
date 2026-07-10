<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\Http\Controllers\AuthController;
use Modules\Dashboard\Http\Controllers\DashboardController;
use Modules\Dashboard\Http\Controllers\OrganizationController;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;

// Guest routes (accessible without authentication)
Route::middleware('guest')->group(function () {
    Route::get('/as-login', [AuthController::class, 'showLoginForm'])->name('dashboard.login');
    Route::post('/as-login', [AuthController::class, 'login']);
});

// Authenticated routes (only for super-admins)
Route::middleware(['auth', SuperAdminMiddleware::class])->group(function () {
    Route::get('/as-dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('dashboard.logout');

    // Organization routes
    Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
    Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
    Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
    Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
    Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');
    Route::get('/organizations/get-upazilas', [OrganizationController::class, 'getUpazilas'])->name('organizations.get-upazilas');
});


