<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'CloudWatch Lite API',
        'status' => 'running',
        'message' => 'Use API endpoints such as /api/health',
    ]);
});
