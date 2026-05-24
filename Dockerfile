FROM php:8.1-fpm-alpine

RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev

RUN docker-php-ext-install pdo pdo_mysql zip

WORKDIR /var/www/html

COPY . /var/www/html

RUN mkdir -p /var/www/html/templates_c \
    && chown -R www-data:www-data /var/www/html/templates_c
