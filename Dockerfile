# Student Online Registration - Production-ready Apache + PHP image
FROM php:8.2-apache

# Enable useful Apache modules
RUN a2enmod rewrite headers

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY index.html style.css script.js process.php /var/www/html/

# Ensure correct permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose HTTP port
EXPOSE 80

# Apache starts automatically via the official image entrypoint
# No need to hard-code localhost – the app uses relative paths
