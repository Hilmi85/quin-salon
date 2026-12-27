#!/usr/bin/env bash
set -e

cd /var/www/html

# Render meneruskan trafik ke port pada env PORT (default 10000 untuk web service).
# Apache disesuaikan agar mendengarkan port tersebut.
PORT="${PORT:-10000}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Bersihkan cache lama agar konfigurasi environment terbaru selalu terpakai.
php artisan optimize:clear >/dev/null 2>&1 || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Pastikan database dapat dijangkau sebelum menjalankan migration.
db_ready="false"
for attempt in 1 2 3 4 5; do
    if php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); Illuminate\Support\Facades\DB::connection()->getPdo();' >/dev/null 2>&1; then
        db_ready="true"
        break
    fi

    echo "Database belum siap (percobaan ${attempt}/5), menunggu 3 detik..."
    sleep 3
done

if [ "${db_ready}" != "true" ]; then
    echo "Gagal terhubung ke database. Periksa DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD, dan DB_SSL_CA." >&2
    exit 1
fi

# Hanya migration additive/non-destruktif yang dijalankan saat startup.
# Jangan pernah menjalankan migrate:fresh, db:wipe, atau seeder otomatis di sini.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Seeder bersifat opsional dan default-nya nonaktif (jangan aktifkan di produksi
# yang sudah berisi data).
if [ "${SEED_DATABASE:-false}" = "true" ]; then
    php artisan db:seed --force
fi

# Migrasi gambar lokal ke R2 bersifat opsional dan default-nya nonaktif.
if [ "${PUSH_IMAGES:-false}" = "true" ]; then
    php artisan images:push || true
fi

exec apache2-foreground
