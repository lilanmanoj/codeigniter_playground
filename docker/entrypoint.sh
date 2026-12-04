#!/bin/sh
# Prepares the bind-mounted CodeIgniter app before handing off to the
# stock php:apache entrypoint. Safe to run on every container start.
set -e

APP_DIR=/var/www/html
cd "$APP_DIR"

# Install Composer dependencies when vendor/ is missing, or when
# composer.lock has changed since the last install.
if [ -f composer.json ]; then
    if [ ! -f vendor/autoload.php ] || [ composer.lock -nt vendor/composer/installed.json ]; then
        echo "entrypoint: running composer install..."
        COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist
    fi
fi

# Apache runs as www-data, but bind-mounted files appear as root-owned
# inside the container (Docker Desktop), so open up writable/.
if [ -d writable ]; then
    chmod -R a+rwX writable || echo "entrypoint: warning: could not chmod writable/"
fi

exec docker-php-entrypoint "$@"
