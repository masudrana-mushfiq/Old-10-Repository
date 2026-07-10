<?php

use Illuminate\Support\Facades\Route;
use Modules\Reminder\Http\Controllers\ReminderController;
use Modules\Reminder\Http\Controllers\ReminderCategoryController;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;

Route::middleware(['auth', SuperAdminMiddleware::class])->group(function () {

    // New comprehensive reminder system
    // Send Instant Reminder
    Route::get('/reminders/send', [ReminderController::class, 'send'])->name('reminders.send');
    Route::post('/reminders/send', [ReminderController::class, 'sendInstant'])->name('reminders.send.store');

    // Schedule Reminders
    Route::get('/reminders/schedule', [ReminderController::class, 'scheduledIndex'])->name('reminders.scheduled.index');
    Route::get('/reminders/schedule/create', [ReminderController::class, 'scheduleCreate'])->name('reminders.schedule.create');
    Route::post('/reminders/schedule', [ReminderController::class, 'scheduleStore'])->name('reminders.schedule.store');
    Route::post('/reminders/schedule/{id}/toggle', [ReminderController::class, 'scheduleToggle'])->name('reminders.schedule.toggle');
    Route::delete('/reminders/schedule/{id}', [ReminderController::class, 'scheduleDestroy'])->name('reminders.schedule.destroy');

    // View Sent Reminders
    Route::get('/reminders/sent', [ReminderController::class, 'sentIndex'])->name('reminders.sent.index');
});