#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed -i "s/__PORT__/${PORT}/g" /etc/nginx/http.d/default.conf

php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

php-fpm -D
exec nginx -g "daemon off;"
