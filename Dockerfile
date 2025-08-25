FROM php:8.1-apache

# Bật mod_rewrite (không bắt buộc nhưng thường cần cho PHP app)
RUN a2enmod rewrite

# Copy source code vào container
COPY src/ /var/www/html/