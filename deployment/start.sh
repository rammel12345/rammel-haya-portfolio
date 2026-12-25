#!/bin/sh
set -eu
: "${DB_URL:?Set Neon database URL}"
: "${RENDER_EXTERNAL_URL:?Missing Render URL}"
: "${APP_KEY:?Set a permanent Laravel application key}"
export APP_URL="$RENDER_EXTERNAL_URL"
php artisan migrate --force --no-interaction
php artisan portfolio:initialize --no-interaction
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
