# Étape 1 : Base PHP CLI
FROM php:8.2-cli

# Définir le répertoire de travail
WORKDIR /var/www

# Installer les dépendances système nécessaires
RUN apt-get update && apt-get install -y \
    git unzip curl libpq-dev libzip-dev libonig-dev libxml2-dev \
    zip \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring zip xml opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copier tout le code de l'application
COPY . .

# Installer Composer (depuis l'image officielle)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Installer les dépendances PHP Laravel
# --no-dev pour production, --optimize-autoloader pour performance
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# Exposer le port de l'application
EXPOSE 10000

# Commande pour lancer le serveur Laravel
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=10000"]
