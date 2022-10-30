FROM php:7.4-apache
WORKDIR "/var/www/html"

# setting these in build time so they won't be exposed during deploy and pass them into setup.sh eventually
ARG APP_KEY
RUN /bin/bash -c ": ${APP_KEY:?Build argument needs to be set and non-empty.}"
ENV APP_KEY=${APP_KEY}

ARG AZURE_STORAGE_KEY
RUN /bin/bash -c ': "${AZURE_STORAGE_KEY:?Build argument needs to be set and non-empty.}"'
ENV AZURE_STORAGE_KEY=${AZURE_STORAGE_KEY}
ARG EASYSHIP_TOKEN
RUN /bin/bash -c ': "${EASYSHIP_TOKEN:?Build argument needs to be set and non-empty.}"'
ENV EASYSHIP_TOKEN=${EASYSHIP_TOKEN}
ARG UNSPLASH_SECRET
RUN /bin/bash -c ': "${UNSPLASH_SECRET:?Build argument needs to be set and non-empty.}"'
ENV UNSPLASH_SECRET=${UNSPLASH_SECRET}
ARG GUEST_TOKEN
RUN /bin/bash -c ': "${GUEST_TOKEN:?Build argument needs to be set and non-empty.}"'
ENV GUEST_TOKEN=${GUEST_TOKEN}
ARG MEDVANTX_INTEGRATE_PASS
RUN /bin/bash -c ': "${MEDVANTX_INTEGRATE_PASS:?Build argument needs to be set and non-empty.}"'
ENV MEDVANTX_INTEGRATE_PASS=${MEDVANTX_INTEGRATE_PASS}

# Fix debconf warnings upon build
ARG DEBIAN_FRONTEND=noninteractive

# enable SSH access to app service
ENV SSH_PASSWD "root:Docker!"

# Install global deps
RUN apt-get update \
    && apt-get -y --no-install-recommends install git zip unzip openssh-server \
	&& echo "$SSH_PASSWD" | chpasswd

COPY docker/sshd_config /etc/ssh/

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

RUN a2enmod rewrite headers

# Start with base PHP config, then add extensions.
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
RUN docker-php-ext-install pdo_mysql

# Install laravel
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer global require "laravel/installer"
ENV PATH="/root/.composer/vendor/bin:${PATH}"
COPY --chown=www-data:www-data . /var/www/html
COPY docker/php-ini-overrides.ini /usr/local/etc/php/conf.d/99-overrides.ini
RUN composer install
RUN chmod 777 -R storage
ADD docker/setup.sh /var/www/html/setup.sh
ENTRYPOINT ["/var/www/html/setup.sh"]
CMD ["apache2-foreground"]
