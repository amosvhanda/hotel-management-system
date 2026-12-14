#!/usr/bin/env bash
# Rebuild/restart THIS app only — same container names, no duplicates.
# Removes orphan containers and unused dangling images so disk does not fill.
#
# Usage (from app root on the server):
#   bash deploy/release.sh
set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f docker-compose.yml ]; then
  echo "Run from the app root (docker-compose.yml missing)." >&2
  exit 1
fi

# --- Always deploy with HTTPS -------------------------------------------------
# .env is mounted read-only into containers, so fix it on the host BEFORE
# containers start and config:cache runs.
env_get() { grep -E "^$1=" .env | head -n1 | cut -d= -f2- || true; }
env_set() {
  if grep -q "^$1=" .env; then sed -i "s|^$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
}
DOMAIN="${DOMAIN:-$(env_get DOMAIN)}"
DOMAIN="${DOMAIN:-hotel.synccode.co.zw}"
echo "==> Enforcing HTTPS settings for https://${DOMAIN}"
env_set DOMAIN "${DOMAIN}"
env_set APP_URL "https://${DOMAIN}"
env_set ASSET_URL "https://${DOMAIN}"
env_set SESSION_SECURE_COOKIE true
# Background sending (queue container) + hotel time zone.
env_set QUEUE_CONNECTION database
grep -q '^APP_TIMEZONE=' .env || env_set APP_TIMEZONE Africa/Harare

# Paynow / EcoCash keys from GitHub Actions secrets (only when provided).
for key in PAYNOW_INTEGRATION_ID PAYNOW_INTEGRATION_KEY PAYNOW_AUTH_EMAIL; do
  val="${!key:-}"
  if [ -n "$val" ]; then
    env_set "$key" "$val"
    echo "    ${key} set from deploy secrets"
  fi
done

# SMTP from GitHub Actions secrets (optional — falls back to existing .env / Admin SMTP).
for key in MAIL_MAILER MAIL_HOST MAIL_PORT MAIL_USERNAME MAIL_PASSWORD MAIL_ENCRYPTION MAIL_FROM_ADDRESS MAIL_FROM_NAME; do
  val="${!key:-}"
  if [ -n "$val" ]; then
    env_set "$key" "$val"
    echo "    ${key} set from deploy secrets"
  fi
done

echo "==> Updating stack in place (same names: mysql/app/nginx/scheduler)"
# Rebuild changed images; recreate only containers whose config/image changed.
# Do not force-recreate healthy unchanged services.
docker compose up -d --build --remove-orphans

echo "==> Waiting for app"
for i in $(seq 1 60); do
  if docker compose exec -T app php -r 'exit(0);' >/dev/null 2>&1; then
    break
  fi
  sleep 2
done

echo "==> Migrate + optimize"
docker compose exec -T app bash deploy/docker-after-deploy.sh

# Host-side belt-and-suspenders: keep mounted ./storage owned by www-data (uid 33).
# Deploy user is rarely root, so prefer sudo when available.
if [ -d storage ]; then
  if [ "$(id -u)" = "0" ]; then
    chown -R 33:33 storage || true
  elif command -v sudo >/dev/null 2>&1; then
    sudo chown -R 33:33 storage || true
  fi
fi

echo "==> Checking the queue worker is running"
queue_running() {
  # Prefer a state check that works across Compose versions.
  local state
  state="$(docker compose ps --format '{{.Name}} {{.State}}' 2>/dev/null | awk '/hotel-queue|queue/ {print $2; exit}')"
  case "${state}" in
    running|Running) return 0 ;;
  esac
  docker compose ps -q queue 2>/dev/null | grep -q . && \
    docker inspect --format '{{.State.Running}}' "$(docker compose ps -q queue)" 2>/dev/null | grep -qi true
}
ok_queue=0
for i in $(seq 1 20); do
  if queue_running; then
    ok_queue=1
    break
  fi
  sleep 2
done
if [ "$ok_queue" -ne 1 ]; then
  echo "Queue worker is not running — restarting:" >&2
  docker compose logs --tail=40 queue >&2 || true
  docker compose up -d --no-deps queue || true
  sleep 8
  if queue_running; then
    echo "Queue worker is running after restart."
  else
    echo "WARNING: queue worker still down — public site is up; emails may delay." >&2
  fi
fi

echo "==> Removing unused dangling images (keeps running images)"
docker image prune -f

echo "==> Disk after prune"
df -h / | tail -1
docker system df

echo "==> Current containers for this project"
docker compose ps
echo "Release done — no extra stacks left behind."
