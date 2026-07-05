# syntax=docker/dockerfile:1.7

FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN --mount=type=secret,id=composer_auth,target=/tmp/auth.json \
    set -eux; \
    if [ -f /tmp/auth.json ]; then \
        mkdir -p /tmp/composer; \
        cp /tmp/auth.json /tmp/composer/auth.json; \
        export COMPOSER_HOME=/tmp/composer; \
    fi; \
    composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --no-scripts \
        --optimize-autoloader

FROM node:24-alpine AS assets

WORKDIR /app
ENV SKIP_REMOTE_FONTS=true

COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources
COPY public ./public
COPY app ./app
COPY --from=vendor /app/vendor ./vendor

RUN npm ci
RUN npm run build

FROM php:8.4-cli-alpine AS app

WORKDIR /var/www/html
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/database/database.sqlite \
    SESSION_DRIVER=file \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync

RUN apk add --no-cache \
        icu-dev \
        libzip-dev \
        sqlite \
        sqlite-dev \
    && docker-php-ext-install \
        bcmath \
        intl \
        pdo_mysql \
        pdo_sqlite \
        zip

COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
COPY . .

RUN set -eux; \
    mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache database; \
    touch database/database.sqlite; \
    chown -R www-data:www-data storage bootstrap/cache database

USER www-data

EXPOSE 8000

CMD ["sh", "-lc", "if [ -z \"$APP_KEY\" ]; then export APP_KEY=\"$(php artisan key:generate --show --no-interaction)\"; fi; php artisan serve --host=0.0.0.0 --port=8000"]
