#!/usr/bin/env bash
# Keep an SSH tunnel open so local apps talk to remote MySQL on localhost:3307
set -euo pipefail

HOST="${STAGING_SSH_HOST:-staging.cloudcarehost.com}"
LOCAL_PORT="${DB_TUNNEL_PORT:-3307}"
REMOTE_HOST="${DB_REMOTE_HOST:-127.0.0.1}"
REMOTE_PORT="${DB_REMOTE_PORT:-3306}"

if lsof -nP -iTCP:"$LOCAL_PORT" -sTCP:LISTEN >/dev/null 2>&1; then
  echo "Tunnel already listening on 127.0.0.1:$LOCAL_PORT"
  exit 0
fi

echo "Opening tunnel: 127.0.0.1:$LOCAL_PORT -> $HOST:$REMOTE_HOST:$REMOTE_PORT"
exec ssh -N -L "${LOCAL_PORT}:${REMOTE_HOST}:${REMOTE_PORT}" "$HOST"
