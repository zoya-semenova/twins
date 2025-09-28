FROM php:7.4-fpm

RUN apt-get update && apt-get install cron jq -y

RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY crontab.cfg /etc/cron.d/crontab
RUN crontab /etc/cron.d/crontab

RUN mkdir -p "/var/log/cron/"
RUN mkdir -p "/var/log/ssl/"


COPY bash.sh /
