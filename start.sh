#!/bin/bash
set -e

mkdir -p /var/run/mysqld /var/lib/mysql
chown -R mysql:mysql /var/run/mysqld /var/lib/mysql

if [ ! -d "/var/lib/mysql/mysql" ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql
fi

mariadbd-safe --datadir=/var/lib/mysql --bind-address=127.0.0.1 &

until mysqladmin ping --silent; do
    sleep 1
done

mysql -u root <<'EOF'
ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING '';
CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
FLUSH PRIVILEGES;
CREATE DATABASE IF NOT EXISTS cna_aacd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EOF

mysql -u root cna_aacd < /var/www/html/database.sql

mkdir -p /var/www/html/uploads
chmod -R 777 /var/www/html/uploads

exec apache2-foreground