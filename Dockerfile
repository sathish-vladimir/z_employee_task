
FROM serversideup/php:8.4-fpm-nginx

WORKDIR /var/www/html

USER root

COPY . .

ENV COMPOSER_ALLOW_SUPERUSER=1

# Install Laravel dependencies
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Laravel writable directories
RUN chown -R www-data:www-data storage bootstrap/cache

ENV NGINX_WEBROOT=/var/www/html/public
ENV NGINX_HTTP_PORT=10000
ENV PHP_OPCACHE_ENABLE=1

USER www-data
