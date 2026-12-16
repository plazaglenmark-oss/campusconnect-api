#!/bin/sh
set -e

# Cache config from Render's environment variables
# (route:cache is skipped on purpose: routes/api.php contains a closure)
php artisan config:cache

# Create / update tables in TiDB
php artisan migrate --force

# Optional one-time demo data (set RUN_SEEDERS=true in Render, then set it back to false)
if [ "$RUN_SEEDERS" = "true" ]; then
  php artisan db:seed --force
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"