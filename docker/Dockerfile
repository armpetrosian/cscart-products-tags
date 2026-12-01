# Образ PHP + Apache для локального запуска CS-Cart
ARG PHP_VERSION=8.1
FROM php:${PHP_VERSION}-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libicu-dev \
        libxml2-dev libcurl4-openssl-dev libonig-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd pdo_mysql mysqli zip intl soap curl mbstring xml opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Разрешаем .htaccess (нужно для SEO-ссылок CS-Cart)
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Настройки PHP, которые требует установщик CS-Cart
RUN { \
        echo 'memory_limit=512M'; \
        echo 'upload_max_filesize=64M'; \
        echo 'post_max_size=64M'; \
        echo 'max_execution_time=300'; \
        echo 'date.timezone=Europe/Moscow'; \
        echo 'display_errors=On'; \
        echo 'error_reporting=E_ALL'; \
    } > /usr/local/etc/php/conf.d/cscart.ini

# www-data получает UID/GID хоста, чтобы не было проблем с правами на файлы
ARG UID=1000
ARG GID=1000
RUN groupmod -o -g ${GID} www-data && usermod -o -u ${UID} www-data
