FROM php:8.4-fpm-alpine

RUN apk add --no-cache nginx postgresql-dev libzip-dev oniguruma-dev icu-dev curl bash \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring zip intl opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
RUN composer dump-autoload --optimize

# Build aset Vite (jika Node tersedia di stage terpisah, bisa pakai multi-stage node:20-alpine)
RUN apk add --no-cache nodejs npm \
    && npm ci && npm run build && apk del nodejs npm

COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 8080
CMD ["/start.sh"]
