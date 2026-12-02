#!/bin/sh
set -eu

PROJECT_DIR=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)

if ! command -v php >/dev/null 2>&1; then
    echo "Ошибка: PHP CLI не найден. Установите PHP или выполните проверку внутри контейнера app." >&2
    exit 1
fi

find "$PROJECT_DIR/app" "$PROJECT_DIR/config" "$PROJECT_DIR/public" -type f -name '*.php' -print0 \
    | xargs -0 -r -n 1 php -l

echo "Проверка синтаксиса PHP завершена успешно."
