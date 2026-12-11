FROM php:8.4-fpm-alpine

# Install system dependencies & extensions (ADDED nodejs and npm here)
RUN apk add --no-cache nginx supervisor postgresql-dev nodejs npm \
    && docker-php-ext-install pdo_mysql pdo_pgsql bcmath opcache

# Configure Nginx & Supervisor
COPY ./docker/nginx.conf /etc/nginx/nginx.conf
COPY ./docker/supervisor.conf /etc/supervisor/conf.d/supervisor.conf

# Copy application files
WORKDIR /var/www/html
COPY . .

# Install composer dependencies
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader

# --- ADD THIS LINE HERE TO BUILD VITE ASSETS ---
RUN npm install && npm run build

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisor.conf"]
