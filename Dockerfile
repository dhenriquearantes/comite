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
    pkg-config \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure intl \
    && docker-php-ext-install intl pcntl dom pdo pgsql pdo_pgsql zip bcmath    

WORKDIR /var/www/html