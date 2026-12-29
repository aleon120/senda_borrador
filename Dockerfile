FROM php:8.2-apache
COPY demo.ini /usr/local/etc/php/conf.d/demo.ini
COPY . /var/www/html/
RUN rm /var/www/html/Dockerfile /var/www/html/demo.ini /var/www/html/README.md \
 && a2enmod headers \
 && echo 'Header set X-Robots-Tag "noindex, nofollow"' > /etc/apache2/conf-enabled/demo.conf \
 && sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf
ENV PORT=10000
