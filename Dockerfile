FROM php:8.2-apache

# Seule extension utile à l'API : pdo_mysql (aucun paquet apt à installer)
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -i 's/Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# On copie seulement ce dont le serveur a besoin, jamais tout le dossier :
# ainsi un fichier .env, le dossier .git ou une clé ne peuvent pas finir dans l'image.
COPY api/ ./api/
COPY assets/ ./assets/
COPY index.php about.php services.php pricing.php faq.php contact.php reservation.php ./
COPY login.php logout.php register.php dashboard.php admin.php admin_login.php ./
COPY index.html main.js styles.css ./

# Le serveur tourne avec l'utilisateur www-data, pas root : port 8080 (un port < 1024 exige root)
USER www-data

EXPOSE 8080
