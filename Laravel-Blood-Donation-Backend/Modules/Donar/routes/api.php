<?php

use Illuminate\Support\Facades\Route;
use Modules\Donar\Http\Controllers\DonarController;
use Modules\Donar\Http\Controllers\ApiDonarController;
use Modules\Donar\Http\Controllers\DonationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('donar', ApiDonarController::class)->names('api.donar');

    // Get donors by authenticated user's upazila
    Route::get('donars/reques_list', [ApiDonarController::class, 'reques_list'])->name('api.donar.by-upazila');

    // Get donors by authenticated user's upazila
    Route::post('donars/update-status', [ApiDonarController::class, 'UpdateStatus'])->name('api.donar.by-status');

    // Create donation and fulfill blood request
    Route::post('donations', [DonationController::class, 'createDonation'])->name('api.donar.create-donation');

    // Update donation status
    Route::put('donations/{id}/status', [DonationController::class, 'updateDonationStatus'])->name('api.donar.update-donation-status');

    // Update donation details (including image)
    Route::post('donations/{id}', [DonationController::class, 'updateDonation'])->name('api.donar.update-donation');

    // Get donations by status
    Route::get('donations/by-status', [DonationController::class, 'getDonationsByStatus'])->name('api.donar.donations-by-status');

    // Like/React to a donation
    Route::post('donations/{id}/like', [DonationController::class, 'likeDonation'])->name('api.donar.like-donation');

    // Comment on a donation
    Route::post('donations/{id}/comment', [DonationController::class, 'commentDonation'])->name('api.donar.comment-donation');

    // Get all likes for a donation
    Route::get('donations/{id}/likes', [DonationController::class, 'getDonationLikes'])->name('api.donar.get-donation-likes');

    // Get all comments for a donation
    Route::get('donations/{id}/comments', [DonationController::class, 'getDonationComments'])->name('api.donar.get-donation-comments');
});
