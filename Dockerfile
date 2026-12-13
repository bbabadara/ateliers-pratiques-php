FROM php:8.2-apache

# Activer les extensions PHP nécessaires
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Activer le module rewrite d'Apache (utile pour les routes propres)
RUN a2enmod rewrite

# Copier la configuration Apache personnalisée si nécessaire
# COPY ./apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
