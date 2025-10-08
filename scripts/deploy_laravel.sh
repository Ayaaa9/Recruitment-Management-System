#!/bin/bash

# Enter html directory
cd /var/www/html/

# Create cache and chmod folders
mkdir -p /var/www/html/bootstrap/cache
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/framework/cache
mkdir -p /var/www/html/public/uploads/
mkdir -p /var/www/html/public/uploads/cins
mkdir -p /var/www/html/public/uploads/brands
mkdir -p /var/www/html/public/uploads/selfies

# Install dependencies
export COMPOSER_ALLOW_SUPERUSER=1
composer install -d /var/www/html/

# Copy configuration from /var/www/.env, see README.MD for more information
cp /var/www/.env /var/www/html/.env

# Migrate all tables
php /var/www/html/artisan migrate

# Clear any previous cached views
php /var/www/html/artisan config:clear
php /var/www/html/artisan cache:clear
php /var/www/html/artisan view:clear

# Optimize the application
php /var/www/html/artisan config:cache
php /var/www/html/artisan optimize
php /var/www/html/artisan route:cache

# Change rights
chmod 777 -R /var/www/html/bootstrap/cache
chmod 777 -R /var/www/html/storage
chmod 777 -R /var/www/html/public/files/
chmod 777 -R /var/www/html/public/uploads/
chmod 777 -R /var/www/html/public/brands/
chmod 777 -R /var/www/html/public/cins/
chmod 777 -R /var/www/html/public/selfies/

chown -R $USER:www-data storage
chown -R $USER:www-data bootstrap/cache
chown -R $USER:www-data /var/www/html/public/uploads/

