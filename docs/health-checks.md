# Health Checks

Health checks allow the platform to test whether a monitored service is reachable.

## Flow

User triggers health check
↓
Laravel calls HealthCheckService
↓
System sends HTTP request to monitored service URL
↓
Response status and response time are recorded
↓
Health check row is saved
↓
Monitored service status is updated

## Endpoint

POST /api/monitored-services/{id}/run-check

This endpoint requires JWT authentication.

## Success behaviour

If the monitored service responds with a successful HTTP response, the system records:

- status code
- response time
- successful result
- checked_at timestamp

The monitored service status is updated to:

operational

## Failure behaviour

If the request fails, times out, or throws an exception, the system records:

- failed result
- response time
- error message
- checked_at timestamp

The monitored service status is updated to:

down

## Why logic is in a service class

The controller handles the HTTP request.

The HealthCheckService handles the actual business logic.

This keeps the controller clean and makes the health check logic reusable later for queues, scheduled jobs, and commands.
