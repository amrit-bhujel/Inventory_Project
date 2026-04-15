#!/bin/bash

# Configuration
APP_DIR="/var/www/ecommerce-api"
GIT_REPO="your-github-repo-url"

echo "🚀 Starting Deployment..."

# Navigate to project directory
cd $APP_DIR

# Pull latest changes
git pull origin main

# Install dependencies (Production)
composer install --no-dev --optimize-autoloader

# Run Migrations
php artisan migrate --force

# Clear and Cache config/routes
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart Queue Worker
php artisan queue:restart

echo "✅ Deployment Successful!"
