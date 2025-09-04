#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

echo "> Building images..."
docker compose build --no-cache --pull | cat

echo "> Starting stack..."
docker compose up -d | cat

echo "> Waiting for MariaDB..."
until docker exec phpmon_db mariadb -uappuser -papppass -e "SELECT 1" >/dev/null 2>&1; do
  sleep 2
  echo -n "."
done
echo " OK"

echo "> Stack is up. Services:"
docker compose ps | cat

echo "Prometheus: http://localhost:9090"
echo "Grafana:   http://localhost:3000 (admin/admin)"
echo "App:       http://localhost/"


