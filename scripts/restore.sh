#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 <backup-file.sql.gz>"
  exit 1
fi

cd "$(dirname "$0")/.."

FILE="$1"
echo "> Restoring from $FILE"
gzip -dc "$FILE" | docker exec -i phpmon_db mariadb -uappuser -papppass appdb
echo "> Done"


