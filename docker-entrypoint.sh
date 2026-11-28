#!/bin/bash
set -e

# Support dynamic PORT provided by Render
PORT=${PORT:-80}
if [ "$PORT" != "80" ]; then
    sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf
fi

# Create .env from .env.example if not provided
if [ ! -f /var/www/html/.env ] && [ -f /var/www/html/.env.example ]; then
    cp /var/www/html/.env.example /var/www/html/.env
fi

# Ensure SQLite database file exists only if sqlite is explicitly chosen
if [ "${DB_CONNECTION}" = "sqlite" ] && [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
    chown www-data:www-data /var/www/html/database/database.sqlite
    chmod 664 /var/www/html/database/database.sqlite
fi

# Wait for MySQL to be ready if using mysql
if [ "${DB_CONNECTION:-mysql}" = "mysql" ] && [ -n "${DB_HOST}" ]; then
    echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
    for i in $(seq 1 30); do
        if php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: 3306), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0); } catch (Throwable \$e) { exit(1); }" 2>/dev/null; then
            echo "MySQL is ready!"
            break
        fi
        sleep 2
    done
fi

# Generate APP_KEY if missing
if [ -z "${APP_KEY}" ] && grep -q "^APP_KEY=$" /var/www/html/.env; then
    php artisan key:generate --force
fi

# Run migrations
php artisan migrate --force || true

# Seed initial SNMIP 2026 event & admin user if events table is empty
php -r "require 'vendor/autoload.php'; \$app = require_once 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); if (class_exists('App\Models\Event') && App\Models\Event::count() === 0) { Artisan::call('db:seed', ['--force' => true]); }" || true

php artisan view:clear
php artisan config:clear

exec apache2-foreground
