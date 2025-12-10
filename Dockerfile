FROM php:8.2-apache

# ----------------------------------------------------
# Устанавливаем системные зависимости
# ----------------------------------------------------
RUN apt-get update && apt-get install -y \
    curl \
    gnupg2 \
    ca-certificates \
    lsb-release \
    apt-transport-https \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    git \
    unzip \
    nano \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd \
    && rm -rf /var/lib/apt/lists/*

# ----------------------------------------------------
# Node.js 20 через NodeSource (лёгкий, официальный)
# ----------------------------------------------------
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

RUN node -v && npm -v

# ----------------------------------------------------
# Apache настройки
# ----------------------------------------------------
RUN a2enmod rewrite

COPY apache/laravel.conf /etc/apache2/sites-available/laravel.conf
RUN a2ensite laravel.conf && a2dissite 000-default.conf

# ----------------------------------------------------
# Composer
# ----------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ----------------------------------------------------
# Рабочая директория
# ----------------------------------------------------
WORKDIR /var/www/html

# ----------------------------------------------------
# Скрипт ожидания БД
# ----------------------------------------------------
COPY wait-for-it.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/wait-for-it.sh

# ----------------------------------------------------
# Исправление прав доступа
# ----------------------------------------------------
RUN chown -R www-data:www-data /var/www/html
