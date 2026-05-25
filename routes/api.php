<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FingerprintController;


/*
|--------------------------------------------------------------------------
| API Routes untuk ESP32 dan Web Admin
|--------------------------------------------------------------------------
*/

// ENDPOINTS UNTUK ESP32 (TANPA AUTH/CSRF)
Route::get('/check-enroll', [FingerprintController::class, 'checkEnroll']);
Route::post('/complete-enroll', [FingerprintController::class, 'completeEnroll']);
Route::post('/attendance', [FingerprintController::class, 'attendance']);
Route::get('/reset-database', [FingerprintController::class, 'resetDatabase']);
Route::post('/clear-enroll', [FingerprintController::class, 'clearEnroll']);

Route::get('/get-enroll-status', [FingerprintController::class, 'getEnrollStatus']);

// ENDPOINTS UNTUK WEB ADMIN (DENGAN CSRF)
Route::middleware(['web'])->prefix('admin')->group(function () {
    Route::post('/trigger-enroll', [FingerprintController::class, 'triggerEnroll']);
    Route::post('/trigger-reset', [FingerprintController::class, 'triggerReset']);
        // NEW: Complete reset system
    Route::post('/reset-complete-system', [FingerprintController::class, 'resetCompleteSystem']);
    Route::get('/check-reset-status', [FingerprintController::class, 'checkResetStatus']);
});

// REAL-TIME STATUS ENDPOINT
Route::get('/realtime-status', [FingerprintController::class, 'getRealtimeStatus']);
Route::post('/set-status', [FingerprintController::class, 'setRealtimeStatus']);
//  ENROLL PROGRESS & CONTROL
Route::get('/enroll-progress', [FingerprintController::class, 'getEnrollProgress']);
Route::post('/cancel-enroll', [FingerprintController::class, 'cancelEnroll']);
// // Reset system (dengan CSRF protection)
// Route::middleware(['web'])->prefix('admin')->group(function () {
//     Route::post('/trigger-enroll', [FingerprintController::class, 'triggerEnroll']);
//     Route::post('/trigger-reset', [FingerprintController::class, 'triggerReset']);


// });
