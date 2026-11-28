#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Ensure runtime directories exist and are writable by Apache
mkdir -p \
    database \
    storage/app/public \
    storage/app/temp/downloads \
    storage/app/temp/thumbnails \
    storage/app/temp/subtitles \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Provide a valid APP_KEY fallback if not configured in platform env vars
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "Warning: APP_KEY was not set; generated an ephemeral APP_KEY for this container."
fi

# Create SQLite database file if using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
fi

chown -R www-data:www-data storage bootstrap/cache database
chmod -R ug+rwX storage bootstrap/cache database

# Run database migrations (sessions, cache, jobs tables)
php artisan migrate --force --no-interaction

# Cache routes and views (skip config:cache so runtime env() lookups like YT_DLP_PATH still work)
php artisan route:cache --no-interaction
php artisan view:cache --no-interaction

# Configure Apache to listen on Render's injected PORT (default 10000)
LISTEN_PORT="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${LISTEN_PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${LISTEN_PORT}>/g" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
