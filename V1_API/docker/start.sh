#!/bin/sh
set -e
cd /var/www/html

# Passport keys come from PASSPORT_PRIVATE_KEY / PASSPORT_PUBLIC_KEY.
# Without them, generate a pair (tokens will not survive a restart).
if [ -z "$PASSPORT_PRIVATE_KEY" ] && [ ! -f storage/oauth-private.key ]; then
    php artisan passport:keys --force
fi

php artisan storage:link || true
php artisan config:cache
php artisan route:cache

# Both apps share the database; retry once if the other one is migrating.
php artisan migrate --force || (sleep 10 && php artisan migrate --force)
php artisan app:passport-setup
php artisan app:seed-if-empty
php artisan app:sync-admin

exec apache2-foreground
