FROM php:8.2-apache
RUN a2enmod rewrite headers
WORKDIR /var/www/html
COPY index.html style.css script.js process.php /var/www/html/
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html
EXPOSE 80
