FROM php:8.4-fpm

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN apt-get update && apt-get install -y \
    libxml2-dev \
    autoconf \
    automake \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    libcurl4-openssl-dev \
    libicu-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    pkg-config \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install intl pdo_pgsql zip gd opcache \
    && pecl install redis \
    && docker-php-ext-enable redis

WORKDIR /var/www/html

ARG APP_VERSAO=dev
ENV APP_VERSAO=${APP_VERSAO}