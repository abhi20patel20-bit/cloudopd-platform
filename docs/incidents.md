# Incidents

Incidents represent service problems detected by failed health checks.

## Incident Statuses

- open
- resolved

## Incident Severities

- low
- medium
- high
- critical

## Creation Rule

When a health check fails, the platform checks whether the monitored service already has an open incident.

If there is no open incident, a new incident is created.

If an open incident already exists, the system does not create a duplicate incident.

## Resolution Rule

When a health check succeeds, the platform checks for an open incident for that service.

If an open incident exists, it is marked as resolved and resolved_at is populated.

## Severity Rules

- No response or timeout: high
- HTTP 5xx response: high
- HTTP 4xx response: medium
- Other failure: low

## API Endpoints

GET /api/incidents

Returns incidents for the authenticated user's organization.

GET /api/incidents/{id}

Returns a single incident if it belongs to the authenticated user's organization.

## Why this matters

This turns health checks into incident lifecycle management.

Instead of only storing raw check results, the platform now understands whether a service is currently experiencing an active problem.
