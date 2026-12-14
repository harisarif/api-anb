#!/bin/bash
# Server deploy script for api.anbrealestate.com
# Install on the VPS with:
#   cp deploy/deploy-api.sh /usr/local/bin/deploy-api && chmod +x /usr/local/bin/deploy-api
set -e
export COMPOSER_ALLOW_SUPERUSER=1

cd /var/www/anb-api
git pull
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
[ -L public/storage ] || php artisan storage:link
php artisan optimize:clear
php artisan optimize
chown -R www-data:www-data storage bootstrap/cache

echo "API deployed ✅"
