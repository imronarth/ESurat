FROM docker.io/library/composer:2 AS composer_stage

FROM php:8.5-apache AS base

RUN apt-get -o Acquire::Retries=3 update \
    && apt-get -o Acquire::Retries=3 install -y --no-install-recommends \
        libfreetype6-dev libicu-dev libjpeg62-turbo-dev libonig-dev libpng-dev libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd intl mbstring mysqli zip \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY --from=composer_stage /usr/bin/composer /usr/local/bin/composer
COPY . .

FROM base AS test
RUN composer install --no-interaction --no-scripts --prefer-dist \
    && composer check-platform-reqs \
    && mkdir -p public/doc writable/cache writable/debugbar writable/logs writable/session writable/uploads
CMD ["vendor/bin/phpunit", "--no-coverage"]

FROM base AS app
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist \
    && composer check-platform-reqs --no-dev \
    && mkdir -p public/doc writable/cache writable/debugbar writable/logs writable/session writable/uploads \
    && chown -R www-data:www-data writable public/doc public/template/dist/img
