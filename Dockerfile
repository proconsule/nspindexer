FROM php:8.4-apache AS server

LABEL org.opencontainers.image.description="Creates a environment to serve PHP files for the nspindexer project."

WORKDIR /var/www/html

USER root

RUN apt-get update -y -qq && \
  a2enmod rewrite && \
  a2enmod headers

RUN rm -f /etc/apache2/sites-available/000-default.conf
RUN echo "memory_limit = -1" > /usr/local/etc/php/conf.d/memory-limit.ini

RUN <<'EOF' cat >> /etc/apache2/sites-available/000-default.conf
<VirtualHost *:80>
    DocumentRoot /var/www/html
    ErrorDocument 404 /index.php

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined

    <Directory /var/www/html>
        Options +FollowSymLinks -MultiViews
        AllowOverride None
        Require all granted

        <IfModule mod_speling.c>
            CheckSpelling On
            CheckCaseOnly On
        </IfModule>
    </Directory>
</VirtualHost>
EOF

RUN mkdir -p "cache" && chown www-data:www-data cache

EXPOSE 80

USER www-data