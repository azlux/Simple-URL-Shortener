FROM php:8-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev libpq-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql pdo_pgsql pdo_sqlite \
    && a2enmod rewrite expires headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . .

RUN cp inc/config.example.php inc/config.php \
    && mkdir -p /var/lib/simple-url-shortener \
    && chown -R www-data:www-data /var/lib/simple-url-shortener

EXPOSE 80
