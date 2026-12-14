# Runs the site with PHP 8.3 + Apache (used by Render)
FROM php:8.3-apache

# Render sends traffic to the port in $PORT (10000 by default)
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/
EXPOSE 10000
