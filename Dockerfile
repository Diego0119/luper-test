FROM php:8.4-fpm-alpine

# Dependencias del sistema
RUN apk add --no-cache \
    git curl bash \
    libpng-dev libxml2-dev libzip-dev \
    zip unzip oniguruma-dev \
    nodejs npm

# Extensiones PHP
RUN docker-php-ext-install \
    pdo_mysql mbstring exif pcntl bcmath gd xml zip

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Instalar dependencias primero (cache de capas)
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-interaction

# Copiar código
COPY . .

# Autoload optimizado
RUN composer dump-autoload --optimize

# Permisos
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage \
    && chmod -R 775 /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
