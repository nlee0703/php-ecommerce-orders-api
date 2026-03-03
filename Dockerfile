FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache rewrite
RUN a2enmod rewrite

# Copy app
COPY . /var/www/html

# Apache config for clean routes
COPY apache.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 80
