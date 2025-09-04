FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
        bash \
        icu-dev \
        mariadb-client \
        curl \
        nginx-mod-http-brotli \
    && docker-php-ext-install pdo pdo_mysql intl

# PHP-FPM status page for exporter
RUN { \
  echo "[www]"; \
  echo "pm.status_path=/status"; \
} >> /usr/local/etc/php-fpm.d/zz-status.conf

WORKDIR /var/www/html

COPY ./php.ini /usr/local/etc/php/conf.d/custom.ini


