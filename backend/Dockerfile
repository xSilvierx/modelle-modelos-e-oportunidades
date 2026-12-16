FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite
COPY frontend/ /var/www/html/
COPY backend/public/index.php /var/www/html/index.php
COPY backend/public/.htaccess /var/www/html/.htaccess
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads
