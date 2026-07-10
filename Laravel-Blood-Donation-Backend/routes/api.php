<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Chat Service API Routes
|--------------------------------------------------------------------------
|
| These routes are used by the chat microservice for token verification
| and chat functionality.
|
*/

// Token verification endpoint (required by chat service)
Route::middleware('auth:sanctum')->get('/verify-token', [ChatController::class, 'verifyToken']);

// Chat-related endpoints (require authentication)
Route::middleware('auth:sanctum')->prefix('chat')->group(function () {
    Route::get('/user', [ChatController::class, 'getUserInfo']);
    Route::get('/users', [ChatController::class, 'getUsers']);
});
