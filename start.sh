#!/bin/sh

# Nettoyer les caches Laravel
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Appliquer les migrations (PostgreSQL sur Render)
php artisan migrate --force

# Si tu veux ajouter des seeds :
# php artisan db:seed --force

# Lancer le serveur Laravel
php artisan serve --host=0.0.0.0 --port=10000
