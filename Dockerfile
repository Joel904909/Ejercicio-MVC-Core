FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends unzip libonig-dev libsqlite3-dev \
    && docker-php-ext-install mbstring pdo_sqlite \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite \
    && sed -i 's|/var/www/html|/var/www/html/public|g; s/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf \
    && echo "Listen 10000" > /etc/apache2/ports.conf
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr DB_CONNECTION=sqlite DB_DATABASE=/var/www/html/database/database.sqlite SESSION_DRIVER=file CACHE_STORE=file
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && touch database/database.sqlite && php artisan migrate --force --seed \
    && chown -R www-data:www-data storage bootstrap/cache database
EXPOSE 10000
CMD ["apache2-foreground"]
