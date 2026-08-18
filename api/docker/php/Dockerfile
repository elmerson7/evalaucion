FROM php:8.5-cli-alpine

RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
EXPOSE 80

CMD ["sh", "-c", "[ -d vendor ] || composer install --no-interaction --no-progress; exec php -S 0.0.0.0:80 public/index.php"]