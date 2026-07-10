<?php

use Illuminate\Support\Facades\Route;
use Modules\Reminder\Http\Controllers\ReminderController;
use Modules\Reminder\Http\Controllers\ReminderCategoryController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('reminders', ReminderController::class)->names('reminder');
});
Route::middleware(['api.key'])->prefix('v1')->group(function () {
    // Get all reminder categories
    Route::post('/public/reminder-categories', [ReminderCategoryController::class, 'index'])
        ->name('reminder.categories.index');
});