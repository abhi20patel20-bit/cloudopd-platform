<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HealthCheckResource;
use App\Jobs\RunHealthCheckJob;
use App\Models\MonitoredService;
use App\Services\HealthCheckService;

class HealthCheckController extends Controller
{
    public function run(MonitoredService $monitoredService, HealthCheckService $healthCheckService)
    {
        if ($monitoredService->organization_id !== auth('api')->user()->organization_id) {
            return response()->json([
                'error' => 'You are not authorized to run a health check for this service.'
            ], 403);
        }

        $healthCheck = $healthCheckService->run($monitoredService);

        return response()->json([
            'data' => new HealthCheckResource($healthCheck),
            'message' => 'Health check completed successfully'
        ], 200);
    }

    public function dispatch(MonitoredService $monitoredService)
    {
        if ($monitoredService->organization_id !== auth('api')->user()->organization_id) {
            return response()->json([
                'error' => 'You are not authorized to dispatch a health check for this service.'
            ], 403);
        }

        RunHealthCheckJob::dispatch($monitoredService->id);

        return response()->json([
            'data' => null,
            'message' => 'Health check job dispatched successfully'
        ], 200);
    }
}
