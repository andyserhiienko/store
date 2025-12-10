#!/bin/bash
set -e

echo "🚀 Установка Laravel в Docker (Apache + MySQL)"

# --- 1. Ввод параметров БД ---
read -p "Введите имя базы данных [laravel]: " DB_NAME
read -p "Введите имя пользователя [laravel]: " DB_USER
if [ "$DB_USER" = "root" ]; then
    echo "❌ Пользователь root недопустим для MYSQL_USER. Используйте любое другое имя, например laravel."
    exit 1
fi
read -s -p "Введите пароль пользователя [secret]: " DB_PASS
echo

DB_NAME=${DB_NAME:-laravel}
DB_USER=${DB_USER:-laravel}
DB_PASS=${DB_PASS:-secret}

# --- 2. Ввод домена ---
read -p "Введите домен проекта [localhost]: " APP_DOMAIN

# --- 3. Подготовка директорий ---
mkdir -p apache src

# --- 4. Dockerfile ---
cat > Dockerfile <<'EOF'
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev zip git unzip curl nano \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd

RUN a2enmod rewrite

COPY apache/laravel.conf /etc/apache2/sites-available/laravel.conf
RUN a2ensite laravel.conf && a2dissite 000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
EOF

# --- 5. Apache конфиг с динамическим доменом ---
cat > apache/laravel.conf <<EOF
<VirtualHost *:80>
    ServerName $APP_DOMAIN
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

# --- 6. docker-compose.yml ---
cat > docker-compose.yml <<EOF
#version: "3.8"
services:
  app:
    build: .
    container_name: laravel-app
    ports:
    #  - "8080:80" Закоммичено, чтобы можно было обращаться не только через localhost:8080
       - "80:80"
    volumes:
      - ./src:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:8.0
    container_name: laravel-db
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: "$(printf '%q' "$DB_PASS")"
      MYSQL_DATABASE: "$(printf '%q' "$DB_NAME")"
      MYSQL_USER: "$(printf '%q' "$DB_USER")"
      MYSQL_PASSWORD: "$(printf '%q' "$DB_PASS")"
    ports:
      - "3308:3306"
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
EOF

# --- 7. Установка Laravel ---
echo "📦 Устанавливаем Laravel..."
cd src
composer create-project laravel/laravel . --prefer-dist

# --- 8. Настройка .env ---
echo "⚙️  Обновляем .env"
# sed -i "s/DB_CONNECTION=.*/DB_CONNECTION=mysql/" .env
# sed -i "s/DB_HOST=.*/DB_HOST=db/" .env
# sed -i "s/DB_PORT=.*/DB_PORT=3306/" .env
# sed -i "s/DB_DATABASE=.*/DB_DATABASE=$DB_NAME/" .env
# sed -i "s/DB_USERNAME=.*/DB_USERNAME=$DB_USER/" .env
# sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$DB_PASS/" .env

ENV_FILE=".env"

# Удаляем старые строки DB_ и APP_URL (если были)
sed -i '/^DB_/d' "$ENV_FILE"
sed -i '/^APP_URL=/d' "$ENV_FILE"

# Добавляем новые значения в конец файла
cat >> "$ENV_FILE" <<EOF

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=$DB_NAME
DB_USERNAME=$DB_USER
DB_PASSWORD=$DB_PASS

APP_URL=http://$APP_DOMAIN

LOG_CHANNEL=stack
LOG_STACK_CHANNELS=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug
EOF

# Дополнительно очищаем кэш конфигурации (если Laravel уже установлен)
if docker compose exec app php artisan --version >/dev/null 2>&1; then
  docker compose exec app php artisan config:clear
fi


# Обновляем URL приложения
sed -i "s|^APP_URL=.*|APP_URL=http://$APP_DOMAIN|" .env

# --- 9. Обновляем config/database.php ---
echo "⚙️  Обновляем src/config/database.php"
cat > config/database.php <<EOF
<?php

use Illuminate\\Support\\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    'default' => env('DB_CONNECTION', 'mysql'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
            'transaction_mode' => 'DEFERRED',
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'db'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', '$DB_NAME'),
            'username' => env('DB_USERNAME', '$DB_USER'),
            'password' => env('DB_PASSWORD', '$DB_PASS'),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-database-'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

    ],

];
EOF

cd ..

# --- 10. 🧹 Очистка старых контейнеров и томов ---
echo
read -p "Хотите очистить старые контейнеры и тома перед запуском? [y/N]: " CLEANUP
if [[ "$CLEANUP" =~ ^[Yy]$ ]]; then
  echo "🧹 Останавливаем и удаляем старые контейнеры и тома..."
  docker compose down -v --remove-orphans || true
  echo "✅ Очистка завершена."
else
  echo "⏩ Пропускаем очистку контейнеров и томов."
fi

# --- 11. 🧱 Добавление домена в /etc/hosts ---
if ! grep -q "$APP_DOMAIN" /etc/hosts; then
  echo "🌐 Добавляем домен в /etc/hosts..."
  echo "127.0.0.1   $APP_DOMAIN" | sudo tee -a /etc/hosts > /dev/null
  echo "✅ Домен $APP_DOMAIN добавлен в /etc/hosts"
else
  echo "ℹ️ Домен $APP_DOMAIN уже присутствует в /etc/hosts"
fi

# --- 12. Запуск Docker ---
echo "🐳 Запускаем Docker Compose..."
docker compose up -d --build

# --- 13. Генерация ключа и миграции ---
until docker compose exec db mysqladmin ping -h"db" --silent; do
  printf "."
  sleep 2
done
echo "🔑 Генерация ключа приложения и запуск миграций..."
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate || true

echo "✅ Готово! Laravel доступен по адресу: http://$APP_DOMAIN/"
echo "📁 Параметры БД:"
echo "  - DB_DATABASE=$DB_NAME"
echo "  - DB_USERNAME=$DB_USER"
echo "  - DB_PASSWORD=$DB_PASS"

echo ""
echo "✅ Конфигурация успешно создана!"
echo "👉 Не забудьте добавить следующую строку в /etc/hosts:"
echo "   127.0.0.1   $APP_DOMAIN"

echo
read -p "Отключить внешний Apache, чтобы ресурс $APP_DOMAIN мог обращаться к Apache, который расположен внутри Docker? [y/N]: " CLEANUP
if [[ "$CLEANUP" =~ ^[Yy]$ ]]; then
  echo " Останавливаем внешний сервер..."

  sudo systemctl stop apache2
  sudo systemctl disable apache2

  echo "⚠️⚠️⚠️ ВАЖНО ⚠️⚠️⚠️"
  echo "Не забудьте включить внешний сервер обратно, когда Docker не понадобится. sudo systemctl start apache2 и sudo systemctl enable apache2"  
else
  echo "⏩  Остановить внешний сервер можно вручную sudo systemctl stop apache2, затем sudo systemctl disable apache2"
fi
