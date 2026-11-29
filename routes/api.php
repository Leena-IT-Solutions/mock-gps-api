<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\TelemetryController;
use App\Models\AppSetting;
use Illuminate\Support\Facades\Route;

Route::get('/app-version', function () {
    $settings = AppSetting::current();
    $apkPath = public_path('downloads/LITS-Mock-GPS-Pro.apk');
    $sizeMb = file_exists($apkPath) ? round(filesize($apkPath) / 1048576, 2) : 7.1;

    return response()->json([
        'status' => true,
        'version_name' => $settings->app_version_name ?: '1.3.2',
        'version_code' => (int) ($settings->app_version_code ?: 6),
        'release_notes' => $settings->app_release_notes ?: 'Latest performance and Fused GPS stability improvements.',
        'size_mb' => $sizeMb,
        'download_url' => route('app.download'),
        'updated_at' => file_exists($apkPath) ? date('d M Y, h:i A', filemtime($apkPath)) : now()->format('d M Y, h:i A'),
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
