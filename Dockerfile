FROM php:8.2-cli

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git unzip curl libpq-dev libzip-dev libonig-dev libxml2-dev \
    zip \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring zip xml opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copier le code
COPY . .

# Rendre start.sh exécutable
RUN chmod +x start.sh

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Installer les dépendances Laravel
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

EXPOSE 10000

CMD ["./start.sh"]
