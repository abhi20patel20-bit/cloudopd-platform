<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\IncidentResource;
use App\Models\Incident;

class IncidentController extends Controller
{
    public function index()
    {
        $incidents = Incident::query()
            ->whereHas('monitoredService', function ($query) {
                $query->where('organization_id', auth('api')->user()->organization_id);
            })
            ->with('monitoredService')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Incidents retrieved successfully',
            'data' => IncidentResource::collection($incidents),
        ], 200);
    }

    public function show(Incident $incident)
    {
        if ($incident->monitoredService->organization_id !== auth('api')->user()->organization_id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this incident.',
            ], 403);
        }

        $incident->load('monitoredService');

        return response()->json([
            'success' => true,
            'message' => 'Incident retrieved successfully',
            'data' => new IncidentResource($incident),
        ], 200);
    }
}
