FROM php:8.2-apache

# Install ekstensi mysqli, pdo, pdo_mysql, dan curl yang dibutuhkan PHP
RUN apt-get update && apt-get install -y libcurl4-openssl-dev pkg-config git unzip && docker-php-ext-install mysqli pdo pdo_mysql curl

# Install Composer secara global
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Aktifkan mod_rewrite Apache jika diperlukan
RUN a2enmod rewrite

WORKDIR /var/www/html

# Salin composer files terlebih dahulu untuk cache dependency
COPY composer.json composer.lock /var/www/html/

# Salin seluruh source code PHP ke root web server Apache dulu agar folder vendor/ tidak tertimpa volume mount
COPY . /var/www/html/

# Jalankan composer install di dalam container
RUN composer install --no-dev --optimize-autoloader

# Berikan izin akses folder
RUN chown -R www-data:www-data /var/www/html
