#!/bin/bash
set -e
mkdir -p /var/run/mysqld /var/lib/mysql
chown -R mysql:mysql /var/run/mysqld /var/lib/mysql
if [ ! -d "/var/lib/mysql/mysql" ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql
fi
mysqld_safe --datadir=/var/lib/mysql --bind-address=127.0.0.1 &
until mysqladmin ping -h 127.0.0.1 --silent; do
    sleep 1
done
mysql -h 127.0.0.1 -u root -e "CREATE DATABASE IF NOT EXISTS cna_aacd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -h 127.0.0.1 -u root cna_aacd < /var/www/html/database.sql
mkdir -p /var/www/html/uploads
chmod -R 777 /var/www/html/uploads
exec apache2-foreground