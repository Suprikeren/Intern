<?php

use App\Http\Controllers\Api\Admin\LeaveController as adminEmploye;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Employee\LeaveController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/google', [AuthController::class, 'handleGoogleCallback']);
Route::get('/google/redirect', [AuthController::class, 'redirectToGoogle']);
Route::middleware('auth:sanctum')->group(function () {

    // Route khusus Employee
    // URL: /api/leaves atau /api/leaves/history
    Route::prefix('employee')->group(function () {
        // Route::get('/leaves', [LeaveController::class, 'index']);
        Route::post('/leaves', [LeaveController::class, 'store']);
    });

    // Route khusus Admin
    Route::prefix('admin')->group(function () {
        Route::get('/leaves', [adminEmploye::class, 'index']);
        Route::patch('/leaves/{id}/status', [adminEmploye::class, 'updateStatus']);
    });

});
