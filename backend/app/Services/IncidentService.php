<?php

namespace App\Services;

use App\Models\HealthCheck;
use App\Models\Incident;
use App\Models\MonitoredService;

class IncidentService
{
    public function handleHealthCheckResult(
        MonitoredService $monitoredService,
        HealthCheck $healthCheck
    ): void {
        if ($healthCheck->is_successful) {
            $this->resolveOpenIncident($monitoredService);
            return;
        }

        $this->createIncidentIfNeeded($monitoredService, $healthCheck);
    }

    private function createIncidentIfNeeded(
        MonitoredService $monitoredService,
        HealthCheck $healthCheck
    ): void {
        $existingOpenIncident = $monitoredService->incidents()
            ->where('status', 'open')
            ->first();

        if ($existingOpenIncident) {
            return;
        }

        $severity = $this->determineSeverity($healthCheck);

        Incident::create([
            'monitored_service_id' => $monitoredService->id,
            'title' => $monitoredService->name . ' is experiencing issues',
            'description' => $this->buildDescription($healthCheck),
            'severity' => $severity,
            'status' => 'open',
            'started_at' => now(),
            'resolved_at' => null,
        ]);
    }

    private function resolveOpenIncident(MonitoredService $monitoredService): void
    {
        $openIncident = $monitoredService->incidents()
            ->where('status', 'open')
            ->latest()
            ->first();

        if (! $openIncident) {
            return;
        }

        $openIncident->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);
    }

    private function determineSeverity(HealthCheck $healthCheck): string
    {
        if ($healthCheck->status_code === null) {
            return 'high';
        }

        if ($healthCheck->status_code >= 500) {
            return 'high';
        }

        if ($healthCheck->status_code >= 400) {
            return 'medium';
        }

        return 'low';
    }

    private function buildDescription(HealthCheck $healthCheck): string
    {
        if ($healthCheck->error_message) {
            return 'Health check failed with error: ' . $healthCheck->error_message;
        }

        return 'Health check failed with HTTP status code: ' . $healthCheck->status_code;
    }
}
