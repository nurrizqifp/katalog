#!/bin/sh
set -e

/usr/local/bin/fix-permissions.sh /var/www/html/storage ${PUID:-1000} ${PGID:-1000}
/usr/local/bin/fix-permissions.sh /var/www/html/bootstrap/cache ${PUID:-1000} ${PGID:-1000}

if ! id -u appuser > /dev/null 2>&1; then
    addgroup -g ${PGID:-1000} appgroup 2>/dev/null || true
    adduser -D -u ${PUID:-1000} -G appgroup appuser 2>/dev/null || true
fi

touch /tmp/fpm-error.log /tmp/fpm-access.log
chown ${PUID:-1000}:${PGID:-1000} /tmp/fpm-error.log /tmp/fpm-access.log
chmod 666 /tmp/fpm-error.log /tmp/fpm-access.log

if [ ! -f /var/www/html/.env ]; then
    touch /var/www/html/.env
fi

if [ -f /var/www/html/public/build/.vite/manifest.json ] && [ ! -f /var/www/html/public/build/manifest.json ]; then
    cp /var/www/html/public/build/.vite/manifest.json /var/www/html/public/build/manifest.json
fi

cd /var/www/html

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link --force || true

if [ "${ENABLE_AUTO_MIGRATE}" = "true" ]; then
    php artisan migrate --force
fi

exec su-exec ${PUID:-1000}:${PGID:-1000} "$@"
