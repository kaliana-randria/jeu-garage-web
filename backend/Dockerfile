# Image PHP 8.2 FPM officielle
FROM php:8.2-fpm

# Installer les dépendances nécessaires pour PostgreSQL et Composer
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git \
    curl \
    zlib1g-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Installer Composer globalement
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html
