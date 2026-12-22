#!/bin/sh
# Подготовка приложения при каждом запуске контейнера
set -e

if php artisan migrate:status > /dev/null 2>&1; then
    # база уже есть: применяем только новые миграции, данные сохраняются
    php artisan migrate --force
else
    # первый запуск: создаём таблицы и демо-данные
    php artisan migrate --seed --force
fi

chown -R www-data:www-data storage bootstrap/cache public/uploads/screenshots

exec "$@"
