#!/bin/bash

# NexaERP - Script de déploiement
# Usage: ./deploy.sh

set -e

echo "🚀 Déploiement NexaERP..."

# Maintenance mode
php artisan down --retry=60

# Pull latest code
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Build assets
npm install
npm run build

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Restart queue workers
php artisan queue:restart

# Storage link
php artisan storage:link 2>/dev/null || true

# Disable maintenance mode
php artisan up

echo "✅ Déploiement terminé avec succès!"
