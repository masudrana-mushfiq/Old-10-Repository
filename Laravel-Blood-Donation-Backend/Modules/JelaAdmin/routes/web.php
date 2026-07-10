<?php

use Illuminate\Support\Facades\Route;
use Modules\JelaAdmin\Http\Controllers\JelaAdminController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('jelaadmins', JelaAdminController::class)->names('jelaadmin');
});
