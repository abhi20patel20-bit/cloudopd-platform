<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthCheckController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\MonitoredServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'cloudops-platform-api',
        'timestamp' => now()->toISOString(),
    ]);
});
Route::get('/version', function () {
    return response()->json(['version' => '1.0.0']);
});

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::apiResource('monitored-services', MonitoredServiceController::class);
    Route::post('/monitored-services/{monitoredService}/run-check', [HealthCheckController::class, 'run']);

    Route::get('/incidents', [IncidentController::class, 'index']);
    Route::get('/incidents/{incident}', [IncidentController::class, 'show']);

    Route::post('/monitored-services/{monitoredService}/dispatch-check', [HealthCheckController::class, 'dispatch']);
});
