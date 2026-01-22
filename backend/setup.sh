#!/usr/bin/env bash
set -euo pipefail

APP_DIR="/var/www"

cd "$APP_DIR"

if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

if grep -q "^APP_KEY=$" .env; then
  php artisan key:generate --force
fi

mkdir -p storage/framework/{cache,views,sessions} bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

php artisan config:clear
php artisan cache:clear
php artisan view:clear

php artisan migrate --force
