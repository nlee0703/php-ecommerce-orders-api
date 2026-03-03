# OmniWe API Starter (PHP + MySQL + Docker)

A simple REST API starter you can push to GitHub to demonstrate:
- REST endpoints (JSON)
- MySQL persistence (PDO)
- Basic validation + error handling
- Dockerized local setup

## Prereqs
- Docker Desktop (Windows/Mac) or Docker Engine (Linux)

## Run
```bash
docker compose up --build
```
API will be available at: http://localhost:8080

## Endpoints
- `GET /health` -> service status
- `GET /api/tasks` -> list tasks
- `POST /api/tasks` -> create task `{ "title": "..." }`
- `PATCH /api/tasks/{id}` -> update `{ "title": "...", "is_done": true }`
- `DELETE /api/tasks/{id}` -> delete

## Quick test (PowerShell)
```powershell
curl http://localhost:8080/health
curl http://localhost:8080/api/tasks
curl -Method POST http://localhost:8080/api/tasks -ContentType application/json -Body '{"title":"Ship OmniWe API demo"}'
```

## Notes
- Database credentials are set in `docker-compose.yml` and injected as environment variables.
- Schema is auto-created on first run via `db/init.sql`.
