<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMonitoredServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'url' => ['sometimes', 'required', 'url', 'max:2048'],
            'service_type' => ['sometimes', 'required', 'string', 'in:http,api,website'],
            'check_interval_seconds' => ['sometimes', 'required', 'integer', 'min:30'],
            'timeout_seconds' => ['sometimes', 'required', 'integer', 'min:1', 'max:60'],
        ];
    }
}
