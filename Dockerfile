FROM node:20-alpine AS node_builder
WORKDIR /build
COPY package.json package-lock.json* ./
RUN npm install
COPY resources ./resources
COPY vite.config.js ./
COPY public ./public
RUN npm run build

FROM composer:2.7 AS composer_builder
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist || composer update --no-dev --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN mkdir -p bootstrap/cache && composer dump-autoload --optimize

FROM php:8.3-fpm-alpine AS production
RUN apk add --no-cache \
    shadow \
    su-exec \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo_mysql \
    gd \
    intl \
    zip \
    mbstring \
    opcache \
    pcntl \
    && sed -i 's|^user = www-data|;user = www-data|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|^group = www-data|;group = www-data|' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's|error_log = /proc/self/fd/2|error_log = /tmp/fpm-error.log|' /usr/local/etc/php-fpm.d/docker.conf \
    && sed -i 's|access.log = /proc/self/fd/2|access.log = /tmp/fpm-access.log|' /usr/local/etc/php-fpm.d/docker.conf

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html

COPY --from=composer_builder /app .
COPY --from=node_builder /build/public/build ./public/build

RUN touch .env && chmod 666 .env

RUN mkdir -p storage/app/public storage/framework/cache storage/framework/sessions \
    storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 755 storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
COPY scripts/fix-permissions.sh /usr/local/bin/fix-permissions.sh
RUN chmod +x /usr/local/bin/entrypoint.sh /usr/local/bin/fix-permissions.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
