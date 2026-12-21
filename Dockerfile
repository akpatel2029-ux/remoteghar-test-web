FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libsqlite3-dev \
    libonig-dev \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql zip mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && cp -n .env.example .env || true \
    && mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 777 storage bootstrap/cache database \
    && php artisan key:generate --force --no-interaction

ENV LOG_CHANNEL=stderr

EXPOSE 10000

CMD php artisan config:clear; \
    php artisan view:clear; \
    php artisan migrate --force --no-interaction; \
    php artisan db:seed --force --no-interaction; \
    php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
