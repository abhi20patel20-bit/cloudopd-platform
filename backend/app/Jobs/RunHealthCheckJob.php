<?php

namespace App\Jobs;

use App\Models\MonitoredService;
use App\Services\HealthCheckService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunHealthCheckJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(
        public int $monitoredServiceId
    ) {
    }

    public function handle(HealthCheckService $healthCheckService): void
    {
        $monitoredService = MonitoredService::findOrFail($this->monitoredServiceId);

        $healthCheckService->run($monitoredService);
    }
}
