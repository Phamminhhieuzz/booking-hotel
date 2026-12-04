# Web đặt phòng khách sạn: PHP 8.3 + Apache. Chỉ chép thư mục web; thư mục tools/ không lên máy chủ.
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && echo "date.timezone=Asia/Ho_Chi_Minh" > /usr/local/etc/php/conf.d/timezone.ini

COPY hotel-web/hotel-web/ /var/www/html/

# Apache chạy bằng www-data: cần quyền ghi để admin tải ảnh phòng lên
RUN chown -R www-data:www-data /var/www/html/img
