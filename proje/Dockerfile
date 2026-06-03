# Resmi PHP Apache imajını kullanıyoruz
FROM php:8.2-apache

# PDO ve MySQL eklentilerini kuruyoruz (PHP'nin veritabanına bağlanması için şart)
RUN docker-php-ext-install pdo pdo_mysql

# URL yönlendirmeleri vs. için Apache rewrite modülünü aktif ediyoruz
RUN a2enmod rewrite

# Gerekli dosya izinlerini ayarlıyoruz (GrapesJS'in klasöre dosya kaydedebilmesi için)
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html