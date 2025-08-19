#!/bin/bash

set -e

if ! grep -q "APP_KEY=base64:" .env; then
    php artisan key:generate
fi

php artisan migrate --force

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

exec "php-fpm -D"
