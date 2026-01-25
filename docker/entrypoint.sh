#!/bin/sh
set -e

echo "Starting Vehicle Booking System..."

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
while ! nc -z mysql 3306; do
    sleep 1
done
echo "MySQL is ready!"

# Wait for Redis to be ready
echo "Waiting for Redis to be ready..."
while ! nc -z redis 6379; do
    sleep 1
done
echo "Redis is ready!"

# Create storage directories if they don't exist
mkdir -p /var/www/html/storage/framework/{sessions,views,cache}
mkdir -p /var/www/html/storage/logs
mkdir -p /var/www/html/bootstrap/cache

# Set proper permissions
echo "Setting permissions..."
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

# Check if .env exists, if not copy from .env.docker
if [ ! -f /var/www/html/.env ]; then
    echo "Creating .env file from .env.docker..."
    cp /var/www/html/.env.docker /var/www/html/.env
fi

# Generate application key if not set
if grep -q "APP_KEY=$" /var/www/html/.env || grep -q "APP_KEY=\"\"" /var/www/html/.env; then
    echo "Generating application key..."
    php artisan key:generate --force
fi

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

# Create storage link
echo "Creating storage link..."
php artisan storage:link || true

# Clear and cache config for production
if [ "$APP_ENV" = "production" ]; then
    echo "Optimizing for production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    echo "Clearing caches for development..."
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
fi

# Seed database if DB_SEED is set to true
if [ "$DB_SEED" = "true" ]; then
    echo "Seeding database..."
    php artisan db:seed --force
fi

echo "Application initialization complete!"

# Execute the main container command
exec "$@"
