FROM php:8.2-apache-bookworm

RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY hotel-web/hotel-web/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
