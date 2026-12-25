#!/usr/bin/env bash
set -e

cd /var/www/html

# Bersihkan cache lama agar konfigurasi environment terbaru selalu terpakai.
php artisan optimize:clear >/dev/null 2>&1 || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${SEED_DATABASE:-false}" = "true" ]; then
    php artisan db:seed --force
fi

if [ "${PUSH_IMAGES:-false}" = "true" ]; then
    php artisan images:push || true
fi

exec apache2-foreground
