FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers

RUN { \
      echo "expose_php = Off"; \
      echo "display_errors = Off"; \
      echo "display_startup_errors = Off"; \
      echo "log_errors = On"; \
      echo "error_log = /proc/self/fd/2"; \
      echo "upload_max_filesize = 6M"; \
      echo "post_max_size = 8M"; \
      echo "session.use_strict_mode = 1"; \
      echo "session.cookie_httponly = 1"; \
    } > /usr/local/etc/php/conf.d/jewj-security.ini

RUN { \
      echo "ServerTokens Prod"; \
      echo "ServerSignature Off"; \
    } > /etc/apache2/conf-available/security-hardening.conf \
    && a2enconf security-hardening

COPY . /var/www/html/

RUN mkdir -p /var/www/html/uploads/updates /var/www/html/uploads/photos /var/www/html/uploads/events \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 755 /var/www/html/uploads

EXPOSE 8080

CMD ["sh", "-c", "PORT_TO_USE=${PORT:-8080}; sed -i \"s/Listen 80/Listen 0.0.0.0:${PORT_TO_USE}/\" /etc/apache2/ports.conf; sed -i \"s/:80>/:${PORT_TO_USE}>/\" /etc/apache2/sites-available/000-default.conf; sed -i \"s/AllowOverride None/AllowOverride All/g\" /etc/apache2/apache2.conf; chown -R www-data:www-data /var/www/html/uploads; exec apache2-foreground"]
