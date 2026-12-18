#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ -z "${APP_KEY:-}" ] && ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force
fi

# Tunggu MySQL siap menerima koneksi
echo "Menunggu koneksi database MySQL..."
MAX_TRIES=30
COUNT=0
until php -r "
    try {
        new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s', getenv('DB_HOST') ?: 'db', getenv('DB_PORT') ?: '3306', getenv('DB_DATABASE') ?: 'inventaris_ti'),
            getenv('DB_USERNAME') ?: 'inventaris',
            getenv('DB_PASSWORD') ?: 'secret'
        );
        exit(0);
    } catch (Throwable \$e) {
        exit(1);
    }
" 2>/dev/null; do
    COUNT=$((COUNT + 1))
    if [ "$COUNT" -ge "$MAX_TRIES" ]; then
        echo "Database tidak merespons setelah ${MAX_TRIES} percobaan."
        exit 1
    fi
    sleep 2
done

php artisan migrate --force

# Jalankan seeder hanya jika tabel users masih kosong
USER_COUNT="$(php -r "
    require 'vendor/autoload.php';
    \$app = require 'bootstrap/app.php';
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\User::count();
" 2>/dev/null || echo 1)"

if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
