FROM php:8.6-fpm

ARG USERNAME=app
ARG USER_UID=1000
ARG USER_GID=$USER_UID
ARG NODE_VERSION=22

ENV COMPOSER_CACHE_DIR=/home/$USERNAME/.composer
ENV NPM_CONFIG_CACHE=/home/$USERNAME/.npm

# install core dependencies
RUN apt-get update && apt-get install -y \
    sudo curl nano htop bind9-host traceroute libtool unzip \
    libfreetype-dev libicu-dev libjpeg62-turbo-dev libonig-dev \
    libpng-dev libpq-dev libwebp-dev libzip-dev wget git

# configure user
RUN groupadd --gid $USER_GID $USERNAME
RUN useradd --uid $USER_UID --gid $USER_GID -m $USERNAME
RUN echo "$USERNAME ALL=(ALL) NOPASSWD:ALL" > /etc/sudoers.d/$USERNAME
RUN chmod 0440 /etc/sudoers.d/$USERNAME
RUN usermod -a -G www-data $USERNAME

# set composer cache dir
RUN mkdir -p /home/$USERNAME/.composer
RUN chown -R $USERNAME:$USERNAME /home/$USERNAME/.composer
RUN chmod -R 775 /home/$USERNAME/.composer

# set npm cache dir
RUN mkdir -p /home/$USERNAME/.npm
RUN chown -R $USERNAME:$USERNAME /home/$USERNAME/.npm
RUN chmod -R 775 /home/$USERNAME/.npm

# install FFmpeg 9 (required by pbmedia/laravel-ffmpeg 9)
COPY --from=mwader/static-ffmpeg:9.0.2 /ffmpeg /ffprobe /usr/local/bin/

# install composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# install nodejs
RUN curl -fsSL https://deb.nodesource.com/setup_$NODE_VERSION.x | bash -
RUN apt install -y nodejs

# install PHP extensions for Laravel, image processing, and database connections
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp
RUN docker-php-ext-install -j"$(nproc)" \
    bcmath exif gd intl mbstring pcntl pdo_mysql pdo_pgsql sockets zip

# install PIE
COPY --from=ghcr.io/php/pie:bin /pie /usr/local/bin/pie

# install Redis and Xdebug
RUN pie install --no-interaction --no-cache 'phpredis/phpredis:~6.4.0@RC'
RUN pie install --no-interaction --no-cache --skip-enable-extension 'xdebug/xdebug:~3.6.0@alpha'

# set aliases
RUN echo "alias ll='ls -la'" >> /home/$USERNAME/.bashrc
RUN echo "alias a='php /var/www/html/artisan'" >> /home/$USERNAME/.bashrc

# init coverage dir
RUN mkdir -p /opt/phpstorm-coverage
RUN chown $USERNAME:$USERNAME /opt/phpstorm-coverage

# set user
USER $USERNAME
