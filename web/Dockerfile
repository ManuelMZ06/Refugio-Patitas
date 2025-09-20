FROM php:8.2-fpm

# Instalar extensiones necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Instalar Nginx
RUN apt-get update && apt-get install -y nginx && rm -rf /var/lib/apt/lists/*

# Configuración de Nginx
COPY nginx.conf /etc/nginx/conf.d/default.conf

# Copiar código
COPY . /var/www/html

WORKDIR /var/www/html

CMD service nginx start && php-fpm
