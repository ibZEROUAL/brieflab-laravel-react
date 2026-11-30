FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev libzip-dev libicu-dev \
    && docker-php-ext-install pdo_pgsql zip intl pcntl \
    && rm -rf /var/lib/apt/lists/*

# OPcache configuration
RUN echo "opcache.enable=1" > /usr/local/etc/php/conf.d/opcache-custom.ini \
    && echo "opcache.enable_cli=1" >> /usr/local/etc/php/conf.d/opcache-custom.ini \
    && echo "opcache.memory_consumption=128" >> /usr/local/etc/php/conf.d/opcache-custom.ini \
    && echo "opcache.validate_timestamps=1" >> /usr/local/etc/php/conf.d/opcache-custom.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
