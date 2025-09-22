FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    build-essential \
    re2c \
    bison \
    libzip-dev \
    libonig-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    libicu-dev \
    zlib1g-dev \
    curl \
    libssl-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
# tokenizer исключён — в официальном образе он обычно включён; сборка tokenizer в образе иногда даёт ошибку с отсутствующим файлом парсера
RUN docker-php-ext-install pdo pdo_mysql zip exif pcntl bcmath sockets xml intl
RUN docker-php-ext-configure gd --with-jpeg --with-freetype && docker-php-ext-install gd

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Configure PHP for Laravel
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Install Composer
COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

# Create working directory
WORKDIR /var/www/html

# Set permissions for Laravel storage and cache
RUN mkdir -p /var/www/html/storage/logs /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html || true

# Expose port 9000 and start php-fpm
EXPOSE 9000
CMD ["php-fpm"]
