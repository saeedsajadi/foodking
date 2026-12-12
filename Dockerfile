# syntax=docker/dockerfile:1

# Base images come from an Iranian Docker Hub mirror so builds work on networks
# where Docker Hub is blocked by sanctions. Override with DOCKER_REGISTRY=docker.io
# if you build outside Iran.
ARG DOCKER_REGISTRY=docker.kernel.ir

FROM ${DOCKER_REGISTRY}/node:24 AS assets
ARG NPM_REGISTRY=https://mirror.kargadan.ir/repository/npm-group/
WORKDIR /app
COPY package.json ./
RUN npm install --registry="${NPM_REGISTRY}" --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

FROM ${DOCKER_REGISTRY}/composer:2 AS vendor
WORKDIR /app
COPY composer.json ./
# composer.json points Packagist at the Iranian Composer mirror.
# Dev dependencies are kept so `docker compose exec app php artisan test` works.
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts

FROM ${DOCKER_REGISTRY}/php:8.4-apache AS app

# Use an Iranian Debian mirror for apt so image builds work under sanctions.
ARG DEBIAN_MIRROR=repo.iut.ac.ir
# Match the container user to the host user so the bind-mounted storage/ directory
# stays writable by Apache. Override with WWWUSER/WWWGROUP when your UID is not 1000.
ARG WWWUSER=1000
ARG WWWGROUP=1000

RUN set -eux; \
    if [ -f /etc/apt/sources.list ]; then \
        sed -i "s|deb.debian.org|${DEBIAN_MIRROR}|g; s|security.debian.org|${DEBIAN_MIRROR}|g" /etc/apt/sources.list; \
    fi; \
    for file in /etc/apt/sources.list.d/*.sources /etc/apt/sources.list.d/*.list; do \
        [ -f "$file" ] || continue; \
        sed -i "s|deb.debian.org|${DEBIAN_MIRROR}|g; s|security.debian.org|${DEBIAN_MIRROR}|g" "$file"; \
    done; \
    apt-get update -o Acquire::Retries=5; \
    apt-get install -y --no-install-recommends \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libzip-dev libicu-dev libonig-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd intl zip bcmath opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*; \
    if [ "${WWWUSER}" != "33" ] || [ "${WWWGROUP}" != "33" ]; then \
        groupmod -o -g "${WWWGROUP}" www-data; \
        usermod -o -u "${WWWUSER}" -g "${WWWGROUP}" www-data; \
    fi

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html
COPY --from=vendor /app/vendor ./vendor
COPY --from=vendor /usr/bin/composer /usr/bin/composer
COPY --from=assets /app/public/build ./public/build

# The application source is bind-mounted at runtime (see docker-compose.yml),
# so it is intentionally not copied into the image. The image only provides
# the PHP/Apache runtime, dependencies, and a prebuilt asset fallback.
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/99-opcache.ini
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]

EXPOSE 80
