#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"

# Bind Apache to Render's injected PORT environment variable
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure Laravel writable directories exist with proper ownership
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache

# Ensure public storage symlink exists (non-fatal if already present)
if [ ! -e /var/www/html/public/storage ]; then
    php /var/www/html/artisan storage:link --no-interaction >/dev/null 2>&1 || true
fi

# Cache config/routes/views safely only when APP_KEY is provided via Render env
# Never run migrations or destructive DB commands automatically on startup
if [ -n "${APP_KEY:-}" ]; then
    php /var/www/html/artisan config:cache --no-interaction || true
    php /var/www/html/artisan route:cache --no-interaction || true
    php /var/www/html/artisan view:cache --no-interaction || true
fi

exec apache2-foreground
