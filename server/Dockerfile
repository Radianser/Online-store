FROM php:8.3-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
        unzip \
        libzip-dev \
    && docker-php-ext-install pdo_mysql mysqli zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer