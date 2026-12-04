FROM php:8.2-apache

# System packages needed by Composer and the intl extension
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libicu-dev libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# Install required PHP extensions (intl is required by CodeIgniter 4)
RUN docker-php-ext-install intl mysqli pdo pdo_mysql zip

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Serve CodeIgniter's public/ directory as the document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application code
COPY src/ /var/www/html/

EXPOSE 80

# Install deps / fix permissions on start (needed because ./src is bind-mounted)
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/app-entrypoint
ENTRYPOINT ["app-entrypoint"]
# Setting ENTRYPOINT resets the base image's CMD, so restate it
CMD ["apache2-foreground"]
