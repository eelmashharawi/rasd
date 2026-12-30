#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p database storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
touch database/database.sqlite
chown -R www-data:www-data database storage bootstrap/cache
chmod -R 775 database storage bootstrap/cache
chmod 664 database/database.sqlite

if [ -n "${APP_KEY}" ]; then
  php artisan config:clear || true
  php artisan route:clear || true
  php artisan view:clear || true
  php artisan migrate --force || true
  php artisan db:seed --force || true
fi

exec apache2-foreground