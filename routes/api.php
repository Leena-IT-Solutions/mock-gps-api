<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\TelemetryController;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Route;

Route::get('/app-version', function () {
    $settings = AppSetting::current();
    $ver = $settings->effectiveVersionInfo();

    return response()->json([
        'status' => true,
        'version_name' => $ver['version_name'],
        'version_code' => $ver['version_code'],
        'release_notes' => $ver['release_notes'],
        'size_mb' => $ver['size_mb'],
        'download_url' => $ver['download_url'],
        'updated_at' => $ver['updated_at'],
    ]);
});

Route::post('/check-mobile', [AuthController::class, 'checkMobile']);
Route::post('/send-otp', [AuthController::class, 'sendOtp']);
Route::post('/reset-password-otp', [AuthController::class, 'resetPasswordWithOtp']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Subscription & Razorpay Auto-Approval Endpoints
    Route::get('/subscription/status', [SubscriptionController::class, 'status']);
    Route::post('/subscription/create-order', [SubscriptionController::class, 'createOrder']);
    Route::post('/subscription/verify-payment', [SubscriptionController::class, 'verifyPayment']);
    Route::get('/subscription/history', [SubscriptionController::class, 'history']);

    // Live Mocking Telemetry Endpoint
    Route::post('/mock/telemetry', [TelemetryController::class, 'log']);
});
