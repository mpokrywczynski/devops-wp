# Etap 1: kompilacja Sass -> zminifikowany CSS (Node nie trafia do obrazu końcowego)
FROM node:24.24.0-alpine3.25 AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY theme/scss/ theme/scss/
RUN npm run build

# Etap 2: oficjalny WordPress + nasz motyw + WP-CLI
FROM wordpress:7.2.0-php8.3-apache

# Łączy obraz w GHCR z repozytorium (uprawnienia i opis paczki)
LABEL org.opencontainers.image.source="https://github.com/mpokrywczynski/devops-wp"

COPY --from=wordpress:cli-2.12.0-php8.3 /usr/local/bin/wp /usr/local/bin/wp

# Apache na porcie 8080, żeby mógł działać bez roota
RUN sed -i 's/Listen 80$/Listen 8080/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:8080>/' /etc/apache2/sites-available/000-default.conf

# Motyw trafia do /usr/src/wordpress; entrypoint obrazu kopiuje go do /var/www/html
COPY --chown=www-data:www-data theme/ /usr/src/wordpress/wp-content/themes/devops-wp/
COPY --from=assets --chown=www-data:www-data /app/theme/assets/ /usr/src/wordpress/wp-content/themes/devops-wp/assets/
RUN rm -rf /usr/src/wordpress/wp-content/themes/devops-wp/scss

# Katalog pod wolumin uploads należy do www-data - nowy wolumin przejmie tego właściciela
RUN mkdir -p /var/www/html/wp-content/uploads \
 && chown -R www-data:www-data /var/www/html/wp-content

# 33 = www-data w obrazie Debiana
USER 33:33
EXPOSE 8080
