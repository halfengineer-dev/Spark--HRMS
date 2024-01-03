FROM php:8.1-apache

RUN apt-get update &&\
    apt-get install --no-install-recommends --assume-yes --quiet ca-certificates  curl git nano
    
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN cp /etc/apache2/mods-available/rewrite.load /etc/apache2/mods-enabled/ && \
    cp /etc/apache2/mods-available/headers.load /etc/apache2/mods-enabled/

RUN sed -e '/<Directory \/var\/www\/>/,/<\/Directory>/s/AllowOverride None/AllowOverride All/' -i /etc/apache2/apache2.conf

RUN docker-php-ext-install -j$(nproc) mysqli && docker-php-ext-enable mysqli && \
 	docker-php-ext-install -j$(nproc) pdo && docker-php-ext-enable pdo && \
	docker-php-ext-install -j$(nproc) pdo_mysql  && docker-php-ext-enable pdo_mysql \
	&&  docker-php-source delete 

RUN apt-get install -y --no-install-recommends  libldap-common libldap2-dev  && \
    docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ && \
    docker-php-ext-install -j$(nproc) ldap && docker-php-ext-enable ldap \
    &&  docker-php-source delete 
    
RUN apt-get install -y --no-install-recommends  default-mysql-client git zip libzip-dev \
	libssl-dev libfreetype6-dev libxpm-dev libjpeg62-turbo-dev \
 	libpng-dev libmcrypt-dev libicu-dev libxml2-dev libwebp-dev \
	&& docker-php-ext-configure gd --enable-gd --with-freetype --with-jpeg --with-webp && \
    docker-php-ext-install -j$(nproc) gd && \
    docker-php-ext-install -j$(nproc) intl && \
    docker-php-ext-install -j$(nproc) opcache && \
    docker-php-ext-install -j$(nproc) exif && \
    docker-php-ext-install -j$(nproc) zip \
    &&  docker-php-source delete 
    
RUN apt-get install -y  --no-install-recommends  libc-client-dev libkrb5-dev \
	&& docker-php-ext-configure imap --with-kerberos --with-imap-ssl && \
	docker-php-ext-install -j$(nproc) imap \
	&&  docker-php-source delete 


RUN apt-get install -y --no-install-recommends  libmemcached-dev \
	&&  pecl install memcached \
	&& docker-php-ext-enable memcached \ 
	&&  docker-php-source delete \
	&& rm -rf /var/lib/apt/lists/* 

RUN docker-php-ext-configure calendar && docker-php-ext-install calendar

RUN  mkdir /etc/ldap
COPY ./ldap.conf /etc/ldap/ldap.conf

USER www-data