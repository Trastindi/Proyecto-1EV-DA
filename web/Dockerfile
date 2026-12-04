FROM php:8.2-apache
RUN docker-php-ext-install mysqli \
 && a2enmod headers \
 && echo "expose_php=Off" > /usr/local/etc/php/conf.d/hardening.ini
COPY apache.conf /etc/apache2/conf-enabled/custom.conf
COPY app/ /var/www/html/
