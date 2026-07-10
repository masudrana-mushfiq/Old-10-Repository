<?php

use Illuminate\Support\Facades\Route;
use Modules\Donar\Http\Controllers\DonarController;
use Modules\Donar\Http\Controllers\DonationController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('donars', DonarController::class)->names('donar');
    Route::get('donars/requests/list', [DonarController::class, 'requests'])->name('donar.requests');

    Route::put('donars/{id}/status', [DonarController::class, 'updateStatus'])->name('donar.update-status');

    // Donations routes
    Route::get('donations', [DonationController::class, 'index'])->name('donations.index');
    Route::put('donations/{id}/status', [DonationController::class, 'updateStatus'])->name('donations.update-status');
});
