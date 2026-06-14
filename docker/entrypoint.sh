#!/bin/bash
set -euo pipefail

cd /var/www/html

mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache public/uploads \
    /var/log/php /var/log/php-fpm

chown -R www-data:www-data storage bootstrap/cache public/uploads /var/log/php /var/log/php-fpm 2>/dev/null || true
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

if [ "${DB_HOST:-host.docker.internal}" != "skip" ]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
    for i in $(seq 1 30); do
        if php -r "
            try {
                new PDO(
                    'mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT'),
                    getenv('DB_USERNAME'),
                    getenv('DB_PASSWORD'),
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );
                exit(0);
            } catch (Throwable \$e) {
                exit(1);
            }
        " 2>/dev/null; then
            echo "MySQL is ready."
            break
        fi
        if [ "$i" -eq 30 ]; then
            echo "Warning: MySQL not ready — continuing (existing schema expected)." >&2
        fi
        sleep 2
    done
fi

if [ ! -f .env ] && [ -f .env.docker.example ]; then
    cp .env.docker.example .env
fi

if [ ! -d vendor/bin ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -f .env ] && ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

exec docker-php-entrypoint "$@"
