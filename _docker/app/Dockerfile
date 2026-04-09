FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
      apt-utils \
      libpq-dev \
      libpng-dev \
      libzip-dev \
      libicu-dev \
      zip unzip \
      git && \
      docker-php-ext-install pdo pdo_mysql mysqli && \
      docker-php-ext-install bcmath && \
      docker-php-ext-install gd && \
      docker-php-ext-install zip && \
      docker-php-ext-install exif && \
      docker-php-ext-install intl && \
      apt-get clean && \
      rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY ./_docker/app/php.ini /usr/local/etc/php/conf.d/php.ini

# Install composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN curl -sS https://mirrors.cloud.tencent.com/composer/ | php -- \
    --filename=composer \
    --install-dir=/usr/local/bin

RUN composer config repos.packagist composer https://mirrors.cloud.tencent.com/composer/ \
    && composer config process-timeout 60

# install node
RUN apt-get update && \
    apt-get install -y nodejs \
    npm

WORKDIR /var/www
