FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && echo 'upload_max_filesize = 5M' > "$PHP_INI_DIR/conf.d/uploads.ini"
