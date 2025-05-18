FROM php:8.2-apache

# Installe les extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpq-dev zip unzip git curl \
    && docker-php-ext-install pdo pdo_pgsql

# Installe Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copie les fichiers de ton projet
COPY . /var/www/html

# Active le dossier public comme racine
WORKDIR /var/www/html
RUN composer install --no-dev --optimize-autoloader

# Active Apache sur le dossier public/
RUN a2enmod rewrite
RUN sed -i 's!/var/www/html!/var/www/html/public!' /etc/apache2/sites-available/000-default.conf
