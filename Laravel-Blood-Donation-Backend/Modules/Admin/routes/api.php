<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminController;
use Modules\Admin\Http\Controllers\ApiAdminController;
use Modules\Admin\Http\Controllers\OrganizationApiController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('admins', ApiAdminController::class)
        ->except(['update', 'destroy', 'store'])
        ->names('api.admins');

    // Custom POST route for updating admin profile with ID
    Route::post('admins/{id}', [ApiAdminController::class, 'store'])->name('api.admins.store');

    Route::post('organizations/assign-admin', [OrganizationApiController::class, 'assignAdminRole'])->name('api.organizations.assign-admin');

});
