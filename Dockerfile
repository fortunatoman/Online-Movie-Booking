FROM php:7.4-apache

# Enable required PHP extensions for this project.
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Apache serves from /var/www/html by default (already correct for this project).

