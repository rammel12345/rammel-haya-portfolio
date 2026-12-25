FROM php:8.3-apache-bookworm AS base
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libonig-dev unzip libicu-dev \
 && docker-php-ext-install pdo_pgsql mbstring intl bcmath opcache \
 && a2enmod rewrite \
 && sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
 && printf 'upload_max_filesize=3M\npost_max_size=5M\nexpose_php=Off\ndisplay_errors=Off\n' > /usr/local/etc/php/conf.d/portfolio.ini \
 && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/html

FROM node:24-bookworm-slim AS node
FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=node /usr/local/ /usr/local/
COPY . .
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction \
 && npm ci --no-audit --no-fund \
 && VITE_APP_NAME="Rammel Haya" npm run build \
 && rm -rf node_modules

FROM base
COPY --from=build /var/www/html /var/www/html
RUN chown -R www-data:www-data storage bootstrap/cache \
 && sed -i 's/\r$//' deployment/start.sh
EXPOSE 80
CMD ["sh","deployment/start.sh"]
