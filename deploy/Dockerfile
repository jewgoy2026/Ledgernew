FROM php:8.4-apache

RUN a2enmod rewrite headers expires

COPY deploy/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/ledger
COPY app ./app
COPY public ./public
COPY views ./views
COPY src ./src
COPY router.php ./router.php

RUN chown -R www-data:www-data /var/www/ledger
