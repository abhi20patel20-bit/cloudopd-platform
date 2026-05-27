<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IncidentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'monitored_service_id' => $this->monitored_service_id,
            'monitored_service' => [
                'id' => $this->whenLoaded('monitoredService', fn () => $this->monitoredService->id),
                'name' => $this->whenLoaded('monitoredService', fn () => $this->monitoredService->name),
                'url' => $this->whenLoaded('monitoredService', fn () => $this->monitoredService->url),
            ],
            'title' => $this->title,
            'description' => $this->description,
            'severity' => $this->severity,
            'status' => $this->status,
            'started_at' => $this->started_at,
            'resolved_at' => $this->resolved_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
