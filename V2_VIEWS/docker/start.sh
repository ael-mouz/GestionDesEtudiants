#!/bin/sh
set -e
cd /var/www/html

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Both apps share the database; retry once if the other one is migrating.
php artisan migrate --force || (sleep 10 && php artisan migrate --force)
php artisan app:seed-if-empty

exec apache2-foreground
