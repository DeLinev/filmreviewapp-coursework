FROM php:8.3-apache AS web

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's|DocumentRoot /var/www/html$|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf \
    && echo 'upload_max_filesize = 5M' > "$PHP_INI_DIR/conf.d/uploads.ini"

# Only the test build needs Composer. The web image supplies pdo_mysql.
FROM composer:2 AS dependencies
WORKDIR /tools
COPY composer.json composer.lock ./
RUN composer validate \
    && composer install --no-interaction --no-progress --no-scripts --no-plugins --ignore-platform-req=ext-pdo_mysql

FROM web AS test
COPY --from=dependencies /tools /tools
COPY --from=dependencies /usr/bin/composer /usr/local/bin/composer
RUN composer --working-dir=/tools check-platform-reqs
