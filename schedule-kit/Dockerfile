# Stage 1: Install dependencies with Composer
FROM composer:2.5 as vendor

WORKDIR /app
COPY database/ database/
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-plugins --no-scripts --no-dev --prefer-dist

# Stage 2: PHP-FPM container
FROM php:8.2-fpm-alpine

WORKDIR /var/www

# Install PHP extensions required by Laravel
RUN apk add --no-cache libzip-dev zip && docker-php-ext-install pdo pdo_mysql zip

# Copy application code from the current directory
COPY . /var/www

# Copy vendor dependencies from the vendor stage
COPY --from=vendor /app/vendor /var/www/vendor

# Copy environment file
RUN cp .env.example .env

# Set permissions for storage and bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache && \
    chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Expose port 9000 for PHP-FPM
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]
