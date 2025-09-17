FROM php:8.3-fpm


# Install dependencies
RUN apt-get update && apt-get install -y \
    nginx \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    supervisor \
    && docker-php-ext-install pdo_mysql

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configure Nginx
#COPY default.conf /etc/nginx/sites-available/default
COPY dockerfiles/php/default.conf /etc/nginx/sites-available/default

# Configure Supervisor (to run PHP-FPM + Nginx in same container)
RUN mkdir -p /var/log/supervisor
COPY --chown=root:root --chmod=644 <<EOF /etc/supervisor/conf.d/supervisord.conf
[supervisord]
nodaemon=true

[program:php-fpm]
command=docker-php-entrypoint php-fpm

[program:nginx]
command=nginx -g "daemon off;"
EOF

WORKDIR /var/www/html

CMD ["/usr/bin/supervisord"]
