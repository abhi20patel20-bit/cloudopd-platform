<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitoredServiceRequest;
use App\Http\Requests\UpdateMonitoredServiceRequest;
use App\Http\Resources\MonitoredServiceResource;
use App\Models\MonitoredService;

class MonitoredServiceController extends Controller
{
    public function index()
    {
        $services = auth('api')
            ->user()
            ->organization
            ->monitoredServices()
            ->with(['healthChecks', 'incidents'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Monitored services retrieved successfully',
            'data' => MonitoredServiceResource::collection($services)->resolve(),
        ]);
    }

    public function store(StoreMonitoredServiceRequest $request)
    {
        $service = auth('api')
            ->user()
            ->organization
            ->monitoredServices()
            ->create([
                'name' => $request->name,
                'description' => $request->description,
                'url' => $request->url,
                'service_type' => $request->service_type,
                'status' => 'unknown',
                'check_interval_seconds' => $request->check_interval_seconds,
                'timeout_seconds' => $request->timeout_seconds,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Monitored service created successfully',
            'data' => (new MonitoredServiceResource($service))->resolve(),
        ], 201);
    }

    public function show(MonitoredService $monitoredService)
    {
        $this->ensureServiceBelongsToUserOrganization($monitoredService);

        $monitoredService->load(['healthChecks', 'incidents']);

        return response()->json([
            'success' => true,
            'message' => 'Monitored service retrieved successfully',
            'data' => (new MonitoredServiceResource($monitoredService))->resolve(),
        ]);
    }

    public function update(UpdateMonitoredServiceRequest $request, MonitoredService $monitoredService)
    {
        $this->ensureServiceBelongsToUserOrganization($monitoredService);

        $monitoredService->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Monitored service updated successfully',
            'data' => (new MonitoredServiceResource($monitoredService->fresh()))->resolve(),
        ]);
    }

    public function destroy(MonitoredService $monitoredService)
    {
        $this->ensureServiceBelongsToUserOrganization($monitoredService);

        $monitoredService->delete();

        return response()->json([
            'success' => true,
            'message' => 'Monitored service deleted successfully',
            'data' => null,
        ]);
    }

    private function ensureServiceBelongsToUserOrganization(MonitoredService $monitoredService): void
    {
        if ($monitoredService->organization_id !== auth('api')->user()->organization_id) {
            abort(response()->json([
                'success' => false,
                'message' => 'You are not authorized to access this monitored service.',
                'data' => null,
            ], 403));
        }
    }
}
