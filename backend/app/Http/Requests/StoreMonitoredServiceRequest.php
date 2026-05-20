<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMonitoredServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('api')->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'url' => ['required', 'url', 'max:2048'],
            'service_type' => ['required', 'string', 'in:http,api,website'],
            'check_interval_seconds' => ['required', 'integer', 'min:30'],
            'timeout_seconds' => ['required', 'integer', 'min:1', 'max:60'],
        ];
    }
}
