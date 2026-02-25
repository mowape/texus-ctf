FROM php:8.2-apache

# Install SQLite database extensions
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Copy all challenge files into the Apache web root
COPY . /var/www/html/

# The Architect's Permission Matrix: Locks down the server but opens the vulnerable files
RUN chown -R www-data:www-data /var/www/html/ \
    && find /var/www/html/ -type d -exec chmod 755 {} \; \
    && find /var/www/html/ -type f -exec chmod 644 {} \; \
    && if [ -d "/var/www/html/uploads" ]; then chmod -R 777 /var/www/html/uploads; fi \
    && if [ -f "/var/www/html/mowape_access.log" ]; then chmod 666 /var/www/html/mowape_access.log; fi \
    && if [ -f "/var/www/html/syndicate.sqlite" ]; then chmod 666 /var/www/html/syndicate.sqlite; fi

EXPOSE 80