FROM php:7.4-cli

RUN docker-php-ext-install pdo_mysql \
    && docker-php-ext-install bcmath \
    && apt-get update \
    && apt-get install -y --no-install-recommends supervisor

RUN mkdir -p "/var/log/supervisor/"

CMD ["supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
