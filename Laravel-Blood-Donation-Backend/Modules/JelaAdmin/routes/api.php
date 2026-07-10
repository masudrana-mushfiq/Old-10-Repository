<?php

use Illuminate\Support\Facades\Route;
use Modules\JelaAdmin\Http\Controllers\JelaAdminController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('jelaadmins', JelaAdminController::class)->names('jelaadmin');
});
