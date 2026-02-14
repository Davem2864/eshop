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

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Installer les dépendances PHP Laravel
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# Exposer le port de l'application
EXPOSE 10000

# Rendre start.sh exécutable dans le container
RUN chmod +x start.sh

# CMD sera remplacé par le script start.sh
CMD ["./start.sh"]
