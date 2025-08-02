#
# Базовый образ php-fpm приложения
#

FROM php:8.2-fpm-alpine3.20 AS application

RUN apk add --update linux-headers

# Это относится к PHP

RUN apk add --no-cache \
    zlib \
    libpng \
    icu-libs \
    gmp \
    libzip-dev

RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    libpng-dev \
    libxml2-dev \
    pcre-dev \
    oniguruma-dev \
    zlib-dev \
    icu-dev \
    gmp-dev \
 && docker-php-ext-configure gd \
 && docker-php-ext-install \
    gd \
    gmp \
    exif \
    mbstring \
    xml \
    pdo \
    pdo_mysql \
    bcmath \
    intl \
    opcache \
    sockets \
    pcntl \
    zip \
 && pecl install mongodb && docker-php-ext-enable mongodb \
 && pecl install igbinary && docker-php-ext-enable igbinary \
 && apk del .build-deps

# Каталог по-умолчанию

WORKDIR /var/www/app

# Настройки php & fpm

RUN mv /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini \
 && sed -i -r "s/;?date.timezone.+/date.timezone=UTC/" /usr/local/etc/php/php.ini

RUN echo "opcache.enable_cli=1" >> /usr/local/etc/php/conf.d/docker-php-ext-opcache.ini \
 && echo "opcache.jit_buffer_size=64M" >> /usr/local/etc/php/conf.d/docker-php-ext-opcache.ini

RUN echo "pm = static" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "pm.max_children = \${PHPFPM_PM_MAX_CHILDREN}" >> /usr/local/etc/php-fpm.d/zz-docker.conf

RUN echo "php_admin_value[memory_limit] = \${PHPFPM_MEMORY_LIMIT}" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "php_admin_value[realpath_cache_ttl] = 600" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "php_admin_value[opcache.max_accelerated_files] = 20000" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "php_admin_value[opcache.preload] = /var/www/app/config/preload.php" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "php_admin_value[upload_max_filesize] = 20M" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && echo "php_admin_value[post_max_size] = 20M" >> /usr/local/etc/php-fpm.d/zz-docker.conf

RUN sed -i "/^\[global\]/a process_control_timeout = 60s" /usr/local/etc/php-fpm.d/zz-docker.conf

# Добавление возможности мониторинга php-fpm

RUN echo "pm.status_path = /status" >> /usr/local/etc/php-fpm.d/zz-docker.conf \
 && wget -O /usr/local/bin/php-fpm-healthcheck https://raw.githubusercontent.com/renatomefi/php-fpm-healthcheck/master/php-fpm-healthcheck \
 && chmod +x /usr/local/bin/php-fpm-healthcheck \
 && apk add --no-cache fcgi

# Установка вендоров на основании composer.lock

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer:2.7.7 /usr/bin/composer /usr/bin/composer

COPY ./composer.* ./

#####################################
# Образ приложения для prod-окружения
#####################################

FROM application AS prod-app-packages

# Копирование кода приложения и
# установка зависимостей

RUN composer install --no-interaction --no-scripts --no-autoloader --no-dev \
 && composer clear-cache

# итоговый prod-образ

FROM prod-app-packages AS prod-application

COPY . .

RUN composer dump-autoload --optimize --classmap-authoritative --no-dev

RUN php artisan cache:clear --env prod \
 && chown -R www-data:www-data bootstrap/cache \
 && chown -R www-data:www-data storage

#################################
# Образ приложения для разработки
#################################

FROM application AS local-debug-application

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
 && pecl install xdebug \
 && docker-php-ext-enable xdebug \
 && echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
 && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
 && echo "xdebug.log_level=0" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
 && apk del .build-deps
