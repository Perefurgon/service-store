# Образ приложения: PHP 8.4 вместе с Apache
FROM php:8.4-apache

# Расширения PHP: MySQL для сайта, GD для тестов загрузки картинок
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev unzip \
    && docker-php-ext-install pdo_mysql gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php.ini /usr/local/etc/php/conf.d/service-store.ini

# Публичный каталог Laravel - public; mod_rewrite нужен для .htaccess
RUN a2enmod rewrite \
    && sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf \
    && echo 'ServerName localhost' >> /etc/apache2/apache2.conf

WORKDIR /var/www/html

# Сначала только зависимости: если composer.lock не менялся, Docker возьмёт этот слой из кэша
COPY composer.json composer.lock ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --no-scripts --no-autoloader

COPY . .
RUN COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --optimize \
    && mkdir -p public/uploads/screenshots storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache public/uploads/screenshots

# sed убирает окончания строк Windows (CRLF), с которыми скрипт не запустится
COPY docker/entrypoint.sh /usr/local/bin/app-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/app-entrypoint && chmod +x /usr/local/bin/app-entrypoint

ENTRYPOINT ["app-entrypoint"]
CMD ["apache2-foreground"]
