FROM php:8.2-apache

# Instalar extensiones PDO MySQL y utilidades necesarias
RUN apt-get update && apt-get install -y \
    default-mysql-client \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql mysqli zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Habilitar mod_rewrite de Apache para URLs amigables
RUN a2enmod rewrite

# Permitir .htaccess (AllowOverride All) en /var/www/html
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Configurar zona horaria de Perú (America/Lima)
RUN echo "date.timezone = America/Lima" > /usr/local/etc/php/conf.d/timezone.ini \
    && echo "upload_max_filesize = 12M\npost_max_size = 12M" > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html

EXPOSE 80
