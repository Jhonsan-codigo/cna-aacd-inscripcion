#!/bin/bash
set -e

# ============================================
# Script de arranque para contenedor Docker
# Arranca MariaDB, crea/importa la BD si hace falta,
# da permisos a uploads y arranca Apache.
# ============================================

# --- Arrancar MariaDB ---
mysqld_safe &
# Esperar a que MariaDB esté listo para recibir conexiones
for i in {1..60}; do
    if mysqladmin ping --silent 2>/dev/null; then
        echo "MariaDB listo."
        break
    fi
    echo "Esperando MariaDB... ($i)"
    sleep 1
done

# --- Crear/importar base de datos si no existe ---
if ! mysql -u root -e "USE cna_aacd" 2>/dev/null; then
    echo "Creando base de datos cna_aacd..."
    mysql -u root -e "CREATE DATABASE cna_aacd DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci"
    echo "Importando schema desde database.sql..."
    mysql -u root cna_aacd < /var/www/html/database.sql
else
    echo "Base de datos cna_aacd ya existe. Omitiendo importación."
fi

# --- Permisos a carpeta uploads ---
chmod -R 777 /var/www/html/uploads

# --- Arrancar Apache en primer plano ---
# Esto mantiene el contenedor corriendo.
echo "Iniciando Apache..."
exec apache2-foreground