<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Auth Routes


// Protected Routes
    Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin Profile (only self)
    Route::get('/admin/profile', [AdminController::class, 'profile']);
    Route::put('/admin/profile', [AdminController::class, 'updateProfile']);
    Route::post('/admin/change-password', [AdminController::class, 'changePassword']);

    // Users (Jamaah) Management
    Route::apiResource('users', UsersController::class);


});
