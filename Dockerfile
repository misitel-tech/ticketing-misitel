#stage1:build FE
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./

RUN npm ci

COPY . .

RUN npm run build

#stage2:build Laravel app
FROM php:8.3-fpm AS app

WORKDIR /var/www/html

#install depedency
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    opcache \
    && rm -rf /var/lib/apt/lists/*

# Aktifkan PHP OPcache untuk performa Production (turunkan TTFB dari ~3s ke ~0.1s)
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'opcache.revalidate_freq=0'; \
    } > /usr/local/etc/php/conf.d/opcache.ini
    
#install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

#copy composer files first
COPY composer.json composer.lock ./

#install depedency php
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

#COPY APP SOURCE
COPY . .

#COPY VITE PRODUCTION
COPY --from=frontend /app/public/build ./public/build

#LARAVEL PERMISSION
RUN chown -R www-data:www-data \
    storage \
    bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
