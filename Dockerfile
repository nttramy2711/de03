FROM php:8.3-apache
RUN docker-php-ext-install mysqli
RUN printf '<Directory /var/www/html/db>\n    Require all denied\n</Directory>\n' > /etc/apache2/conf-available/deny-db.conf \
    && a2enconf deny-db
COPY . /var/www/html/
