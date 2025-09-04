#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

BACKUP_DIR=${1:-backups}
mkdir -p "$BACKUP_DIR"

TS=$(date +%Y%m%d-%H%M%S)
FILE="$BACKUP_DIR/mariadb-appdb-$TS.sql.gz"

echo "> Dumping MariaDB to $FILE"
docker exec phpmon_db mariadb-dump -uappuser -papppass appdb | gzip -9 > "$FILE"
echo "> Done"


