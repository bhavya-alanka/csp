FROM php:8.2-apache

# Install PostgreSQL PHP extensions
RUN docker-php-ext-install pgsql pdo_pgsql

# Enable Apache rewrite
RUN a2enmod rewrite

# Change Apache port to Render's port
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Copy project files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["apache2-foreground"]