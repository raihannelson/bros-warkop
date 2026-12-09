FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html/

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

EXPOSE 8080

CMD ["sh", "-c", "PORT_TO_USE=${PORT:-8080}; sed -i \"s/:80/:${PORT_TO_USE}/g\" /etc/apache2/sites-available/000-default.conf && sed -i \"s/Listen 80/Listen ${PORT_TO_USE}/g\" /etc/apache2/ports.conf && exec apache2-foreground"]
