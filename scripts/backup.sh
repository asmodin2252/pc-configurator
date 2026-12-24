#!/usr/bin/env bash
# РГР. Резервна копія бази pcshop зі стиснення і ротацією (з ЛР №5).
# Запуск із кореня проєкту:  bash scripts/backup.sh
# Розклад (Linux/macOS, cron):  15 2 * * * cd /шлях/до/проєкту && bash scripts/backup.sh >> backups/backup.log 2>&1
set -euo pipefail
cd "$(dirname "$0")/.."
# shellcheck disable=SC1091
source .env

BACKUP_DIR="${BACKUP_DIR:-./backups}"
KEEP_DAYS="${KEEP_DAYS:-7}"
DB="${DB_NAME:-pcshop}"
STAMP="$(date +%F_%H%M%S)"
FILE="$BACKUP_DIR/${DB}_${STAMP}.sql.gz"
mkdir -p "$BACKUP_DIR"

# Дамп виконується всередині контейнера БД від root; пароль передається через змінну оточення,
# а не в аргументах команди (щоб не світився у списку процесів).
docker compose exec -T -e MYSQL_PWD="${DB_ROOT_PASS}" db \
    mysqldump -uroot --single-transaction --routines --triggers --events "$DB" \
  | gzip > "$FILE"

gzip -t "$FILE"                                   # перевірка цілісності архіву
echo "OK  $FILE  $(du -h "$FILE" | cut -f1)"

# Ротація: видалити копії, старші за KEEP_DAYS днів.
find "$BACKUP_DIR" -name "${DB}_*.sql.gz" -mtime +"$KEEP_DAYS" -print -delete
