#!/bin/sh
set -e

PORT="${PORT:-8080}"
chmod 0777 /app /app/esports.sqlite 2>/dev/null || true
exec php -S "0.0.0.0:${PORT}" -t /app
