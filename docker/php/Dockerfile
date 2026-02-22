FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    libonig-dev  \
    libzip-dev \
    libxml2-dev \
    unzip \
    curl \
    git \
    && docker-php-ext-install \
    pdo_mysql \
    bcmath \
    zip \
    xml \
    sockets \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* 

RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs    

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www