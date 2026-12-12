#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Substitute dynamic PORT in Nginx configuration
sed -i "s/__PORT__/$PORT/g" /etc/nginx/sites-available/default

# Ensure storage and database directories exist and have proper permissions
mkdir -p /var/www/html/storage/app/public \
         /var/www/html/storage/app/templates \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /var/www/html/database \
         /var/www/html/public/css \
         /var/www/html/public/js

# Setup SQLite if using sqlite
if [ "${DB_CONNECTION}" = "sqlite" ] || [ -z "${DB_CONNECTION}" ]; then
    if [ ! -f /var/www/html/database/database.sqlite ]; then
        touch /var/www/html/database/database.sqlite
    fi
    chmod 666 /var/www/html/database/database.sqlite
fi

# Set ownership and permissions for web server (www-data)
chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/database \
    /var/www/html/resources/views/gerador-template
chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/database \
    /var/www/html/resources/views/gerador-template

# Somente libera escrita em pastas de código se AI_STUDIO_ALLOW_CODE_EDIT=true
if [ "${AI_STUDIO_ALLOW_CODE_EDIT:-false}" = "true" ]; then
    chown -R www-data:www-data \
        /var/www/html/app \
        /var/www/html/resources \
        /var/www/html/routes \
        /var/www/html/config \
        /var/www/html/public/css \
        /var/www/html/public/js
    chmod -R 775 \
        /var/www/html/app \
        /var/www/html/resources \
        /var/www/html/routes \
        /var/www/html/config \
        /var/www/html/public/css \
        /var/www/html/public/js
fi

# Protege arquivo de chaves do AI Studio (somente dono www-data)
if [ -f /var/www/html/storage/app/ai/settings.json ]; then
    chown www-data:www-data /var/www/html/storage/app/ai/settings.json
    chmod 600 /var/www/html/storage/app/ai/settings.json
fi

echo "==> Creating storage link..."
php artisan storage:link --force || true

echo "==> Running database migrations..."
php artisan migrate --force

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    echo "==> Running database seeders..."
    php artisan db:seed --force
fi

echo "==> Caching Laravel configuration, routes and views..."
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# O worker roda dentro do mesmo container/filesystem da aplicação. Isso é
# obrigatório para que correções e edições de código do AI Studio enxerguem
# exatamente os mesmos arquivos que o php-fpm acabou de alterar.
if [ "${RUN_QUEUE_WORKER:-true}" = "true" ]; then
    echo "==> Starting in-container queue worker..."
    (
        while true; do
            php /var/www/html/artisan queue:work --sleep=2 --tries=1 --timeout=300 >> /var/www/html/storage/logs/queue.log 2>&1
            echo "[$(date '+%Y-%m-%d %H:%M:%S')] queue worker encerrou; reiniciando em 3s" >> /var/www/html/storage/logs/queue.log
            sleep 3
        done
    ) &
fi

echo "==> Starting PHP-FPM and Nginx on port $PORT..."
php-fpm -D
nginx -g 'daemon off;'

