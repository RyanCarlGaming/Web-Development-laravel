FROM php:8.4-fpm-alpine

# Install system dependencies & extensions
RUN apk add --no-cache nginx supervisor postgresql-dev nodejs npm \
    && docker-php-ext-install pdo_mysql pdo_pgsql bcmath opcache

# Configure Nginx & Supervisor
COPY ./docker/nginx.conf /etc/nginx/nginx.conf
COPY ./docker/supervisor.conf /etc/supervisor/conf.d/supervisor.conf

# Set working directory and copy application files
WORKDIR /var/www/html
COPY . .

# Install composer dependencies
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader && php artisan route:clear

# Run asset building inside the web directory
RUN npm install
RUN env ASSET_URL=/ npm run build

# Ensure correct file permissions for the webserver
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public

EXPOSE 80

CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisor.conf"]
