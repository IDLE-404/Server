# Stage 1: Install dependencies with Composer
FROM composer:2.5 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-plugins --no-scripts --no-dev --prefer-dist

# Stage 2: PHP-FPM container
FROM php:8.2-fpm-alpine

WORKDIR /var/www

# Install PHP extensions required by Laravel
RUN apk add --no-cache libzip-dev zip git bash shadow && \
    docker-php-ext-install pdo pdo_mysql zip

# Copy application code
COPY . /var/www

# Copy vendor from the previous stage
COPY --from=vendor /app/vendor /var/www/vendor

# Copy environment file if it doesn't exist
RUN [ -f .env ] || cp .env.example .env

# Set permissions for storage and bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
    chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Switch to www-data user for PHP-FPM
USER www-data

# Expose port 9000 for PHP-FPM
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
