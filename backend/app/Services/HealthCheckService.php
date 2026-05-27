<?php

namespace App\Services;

use App\Models\HealthCheck;
use App\Models\MonitoredService;
use Illuminate\Support\Facades\Http;
use Throwable;
use App\Services\IncidentService;

class HealthCheckService
{
    public function __construct(
        private IncidentService $incidentService
    ) {
    }

    public function run(MonitoredService $monitoredService): HealthCheck
    {
        $startedAt = microtime(true);

        try {
            $response = Http::timeout($monitoredService->timeout_seconds)
                ->get($monitoredService->url);

            $responseTimeMs = (int) ((microtime(true) - $startedAt) * 1000);

            $isSuccessful = $response->successful();

            $healthCheck = HealthCheck::create([
                'monitored_service_id' => $monitoredService->id,
                'status_code' => $response->status(),
                'response_time_ms' => $responseTimeMs,
                'is_successful' => $isSuccessful,
                'error_message' => null,
                'checked_at' => now(),
            ]);

            $monitoredService->update([
                'status' => $isSuccessful ? 'operational' : 'down',
            ]);

            $this->incidentService->handleHealthCheckResult($monitoredService, $healthCheck);

            return $healthCheck;
        } catch (Throwable $exception) {
            $responseTimeMs = (int) ((microtime(true) - $startedAt) * 1000);

            $healthCheck = HealthCheck::create([
                'monitored_service_id' => $monitoredService->id,
                'status_code' => null,
                'response_time_ms' => $responseTimeMs,
                'is_successful' => false,
                'error_message' => $exception->getMessage(),
                'checked_at' => now(),
            ]);

            $monitoredService->update([
                'status' => 'down',
            ]);

            $this->incidentService->handleHealthCheckResult($monitoredService, $healthCheck);

            return $healthCheck;
        }
    }
}
