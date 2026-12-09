# Wispr API archetype

A stateless JSON API, and nothing else: no session, no CSRF, no templates.

- `GET /health` answers `{"status":"ok","time":"..."}`.
- `GET /items` answers an empty collection — the skeleton ships no storage.
- `POST /items` validates `name`, answers `201` with the created payload, or
  `422` with `{"errors": {...}}`.

Run it from the repository root:

    php8.6 apps/api/bin/wispr map
    php8.6 apps/api/bin/wispr serve 127.0.0.1:8081

Then `curl -s http://127.0.0.1:8081/health` and
`curl -s -X POST -H 'Content-Type: application/json' -d '{"name":"Desk"}' .../items`.
Send `Accept: application/json` so framework errors are JSON too.

Install it as a project, or copy the folder inside the Wispr repository:

    composer create-project wispr/api my-api --stability=alpha

The kernel CLI wraps that call: `wispr new api my-api`. Then add your own
routes under `app/<Feature>/`. The README is part of the archetype.
