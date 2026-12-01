FROM php:8.2-apache

ENV PORT=10000

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libonig-dev \
    && docker-php-ext-install -j"$(nproc)" mbstring pdo_mysql \
    && (getent group 1000 >/dev/null || groupadd -g 1000 menu-secrets) \
    && usermod -a -G 1000 www-data \
    && a2enmod rewrite headers setenvif \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\nSetEnvIf X-Forwarded-Proto https HTTPS=on\n<Files "setup.php">\n    Require all denied\n</Files>\n' > /etc/apache2/conf-available/mesa-dorada.conf \
    && a2enconf mesa-dorada \
    && printf 'upload_max_filesize=8M\npost_max_size=16M\nmemory_limit=256M\n' > /usr/local/etc/php/conf.d/mesa-dorada.ini \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/

RUN mkdir -p /var/www/html/imagenes/platos/catalogo /var/www/html/imagenes/brand \
    && chown -R www-data:www-data /var/www/html/imagenes \
    && chmod -R u+rwX,g+rX /var/www/html/imagenes

EXPOSE 10000
