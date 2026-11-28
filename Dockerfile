# ===================================================
# SIAKAD UKRI Runtime (PHP-FPM + Nginx + PostgreSQL/SQLite)
# ===================================================
FROM php:8.4-fpm-alpine

WORKDIR /var/www/html

RUN apk add --no-cache \
    bash \
    curl \
    nginx \
    supervisor \
    postgresql-client \
    libpq-dev \
    sqlite-dev \
    libzip-dev \
    icu-dev \
    && docker-php-ext-install pdo_pgsql pgsql pdo_sqlite pcntl bcmath zip intl exif \
    && apk del libpq-dev sqlite-dev libzip-dev icu-dev \
    && apk add --no-cache libpq sqlite-libs libzip icu-libs

RUN mkdir -p /run/nginx /var/log/supervisor /etc/supervisor/conf.d
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-siakad.ini

COPY . /var/www/html

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
