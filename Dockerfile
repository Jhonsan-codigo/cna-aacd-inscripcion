FROM php:8.2-apache

# --- Instalar system dependencies + extensiones PHP ---
RUN apt-get update && apt-get install -y \
    mariadb-server \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mysqli gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# --- Copiar todo el proyecto al contenedor ---
COPY . /var/www/html/

# --- Script de arranque ---
COPY start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# --- Exponer puerto 80 ---
EXPOSE 80

# --- Comando por defecto: usar script de arranque ---
CMD ["bash", "/usr/local/bin/start.sh"]