
FROM php:8.3-apache

# Installer le driver PDO MySQL
RUN docker-php-ext-install pdo_mysql

# Activer Apache rewrite
RUN a2enmod rewrite

WORKDIR /var/www/html
