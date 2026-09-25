#!/usr/bin/env bash
# Open a MySQL shell on the staging DB over SSH (password from local .env — no prompts)
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
ENV_FILE="${ROOT_DIR}/.env"
HOST="${STAGING_SSH_HOST:-staging.cloudcarehost.com}"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "Missing $ENV_FILE — copy .env.example to .env and set DB_PASSWORD."
  exit 1
fi

DB_DATABASE="$(grep -E '^DB_DATABASE=' "$ENV_FILE" | tail -1 | cut -d= -f2- | tr -d '\r' | sed 's/^"//;s/"$//')"
DB_USERNAME="$(grep -E '^DB_USERNAME=' "$ENV_FILE" | tail -1 | cut -d= -f2- | tr -d '\r' | sed 's/^"//;s/"$//')"
DB_PASSWORD="$(grep -E '^DB_PASSWORD=' "$ENV_FILE" | tail -1 | cut -d= -f2- | tr -d '\r' | sed 's/^"//;s/"$//')"

DB_DATABASE="${DB_DATABASE:-cloudcarehost_staging}"
DB_USERNAME="${DB_USERNAME:-cloudcarehost_staging}"

if [[ -z "${DB_PASSWORD}" ]]; then
  echo "Set DB_PASSWORD in $ENV_FILE once, then re-run: ./scripts/db.sh"
  exit 1
fi

extra=""
if [[ $# -gt 0 ]]; then
  extra=$(printf ' %q' "$@")
fi

# -p'pass' (no space) — MYSQL_PWD is ignored by this MariaDB install
exec ssh -t "$HOST" "mysql -u '${DB_USERNAME}' -p'${DB_PASSWORD}' '${DB_DATABASE}'${extra}"
