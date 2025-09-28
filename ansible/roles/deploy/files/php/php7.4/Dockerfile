FROM php:7.4-fpm

RUN echo 'deb https://mirror.yandex.ru/debian/ bullseye main' > /etc/apt/sources.list \
    && echo 'deb https://mirror.yandex.ru/debian-security bullseye-security main' >> /etc/apt/sources.list \
    && echo 'deb https://mirror.yandex.ru/debian/ bullseye-updates main' >> /etc/apt/sources.list


RUN apt-get update && apt-get install -y \
                curl \
                openssl \
                wget \
                imagemagick \
                webp \
                libmagickwand-dev \
                libzip-dev \
                libwebp-dev \
                libmagickcore-dev \
                ssmtp \
                mailutils \
                chromium


# Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
--install-dir=/usr/bin --filename=composer && chmod +x /usr/bin/composer

RUN docker-php-ext-install pdo pdo_mysql mysqli
RUN docker-php-ext-install exif

RUN pecl install imagick
RUN docker-php-ext-enable imagick
#
RUN PHP_OPENSSL=yes
RUN docker-php-ext-install xml
RUN docker-php-ext-install filter
RUN docker-php-ext-install zip
RUN docker-php-ext-install bcmath

RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp
RUN docker-php-ext-install gd
RUN docker-php-ext-install intl

# Install redis
RUN pecl install redis
RUN docker-php-ext-enable redis

RUN docker-php-ext-install sockets

COPY chromium-launcher.sh /usr/bin/chromium-browser
RUN chmod +x /usr/bin/composer

#RUN  useradd -rm -s /bin/bash -g root -G sudo -u 1001 www-data
RUN usermod -g root www-data

USER www-data

CMD ["php-fpm"]
