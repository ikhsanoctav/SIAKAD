#!/bin/sh
set -e

echo "==> Starting SIAKAD UKRI Container Initialization..."

rm -f /var/www/html/bootstrap/cache/*.php

mkdir -p /var/www/html/storage/app/public/dispensations \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

if [ "$DB_CONNECTION" = "pgsql" ] && [ -n "$DB_HOST" ]; then
    echo "==> Waiting for PostgreSQL at $DB_HOST:${DB_PORT:-5432}..."
    until pg_isready -h "$DB_HOST" -p "${DB_PORT:-5432}" -U "${DB_USERNAME:-postgres}" > /dev/null 2>&1; do
        echo "Database is unavailable - sleeping 2 seconds..."
        sleep 2
    done
    echo "==> Database connection established!"
fi

if [ -z "$APP_KEY" ]; then
    echo "==> Generating Application Key..."
    php artisan key:generate --force
fi

echo "==> Running Database Migrations..."
php artisan migrate --force

if [ "$RUN_SEEDERS" = "true" ] || [ ! -f /var/www/html/storage/installed ]; then
    echo "==> Running SIAKAD Database Seeders (10 Roles & PRD Data)..."
    php artisan db:seed --force || true
    touch /var/www/html/storage/installed
fi

echo "==> Creating storage symlink..."
rm -rf /var/www/html/public/storage 2>/dev/null || true
php artisan storage:link --force || true

rm -f /var/www/html/bootstrap/cache/*.php

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "==> SIAKAD UKRI Application is ready on port 80 (host :8001)!"
exec "$@"
