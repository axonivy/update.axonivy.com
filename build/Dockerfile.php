FROM php:8.6-apache
ADD 000-default.conf /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite

# install mysq libs for php
RUN docker-php-ext-install pdo pdo_mysql

# user for jenkins pipeline
RUN addgroup --gid 1000 build && adduser --uid 1000 --gid 1000 --disabled-password --gecos "" build
RUN usermod -a -G build www-data
