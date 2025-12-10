<?
0. Все команды по поднятию доккера и установке Laravel с нуля собраны в самописном bash-скрипте 
setup_laravel_docker_interactive.sh. Этот файл расположен в корне проекта.

0.1. Чтобы запустить этот скрипт необходимо перейти в проект:
cd /var/www/myproject.com 

0.2. Контрольно очистить доккер: 
docker compose down -v --rmi all
docker system prune -a --volumes

0.3. Пересоздать каталоги с прежним проектом:
sudo mkdir -p /var/www/store.tt
sudo chown $USER:$USER /var/www/store.tt
cd /var/www/store.tt

0.4. Назначить права доступа bash-скрипту:
chmod +x setup_laravel_docker_interactive.sh

0.5. Выполнить этот файл (попутно вводя названия БД, паролей и ресурса когда будут появляться запросы на это):
./setup_laravel_docker_interactive.sh + [Enter]

0.6. ВАЖНО!!! Важно, чтобы после распаковки контейнера были отключены внешние по отношению к контейнеру сервера Apache/Nginx, которые слушают 80й порт. Поэтому стопорим внешний апач (если он установлен): 
sudo systemctl stop apache2
sudo systemctl disable apache2


1. Несколько общих сведений по доккеру:

Docker Engine ставится глобально, что не предусматривает локальной установки только для одного отдельного проекта.
В то же время, можно ли создать окружение Docker только для одного проекта, используя для этого
docker-compose.yml или Laravel Sail.
Конфликтов с другими проектами не будет, если им задать разные контейнеры и порты. root-доступ нужен только для установки Docker Engine


1. Чтобы веб-ресурс, развёрнутый в доккере стал доступен в браузере, необходимо установить фокус на директории с проектом: 
cd /var/www/myproject.com 

1.1. Затем, находясь в выбранной директрии, необходимо в терминале включить (поднять) доккер:

docker compose up -d
sudo systemctl status docker

1.2. Можно также:
sudo systemctl start docker
Проверить: 
docker ps

sudo rm -rf /var/www/store.tt
cd /var/www

2. Чтобы внести измения в проект (конфиги сервера внутри доккера, отредактировать файл конфигов .env и прочее), прежде чем вводить nano-команды, следует войти в доккер: 

docker compose exec app bash
...выполнение команд

3. Конфиги Laravel (в т.ч. и подключения к БД)  хранятся этих трёх файлах:

3.1. nano .env (прямо так, "nano .env", а не "nano /src/.env" поскольку после входа в доккер через dМожно ли установить Docker только для проекта?	❌ Нет, Docker Engine ставится глобально
Можно ли сделать окружение Docker только для одного проекта?	✅ Да, через docker-compose.yml или Laravel Sail
Будут ли конфликты с другими проектами?	🚫 Нет, если им задать разные контейнеры и порты
Нужен ли root-доступ?	⚙️ Только для установки Docker Engineocker compose exec app bash, пользователь попадает в директорию /src, где расположен проект)
3.2. nano Dockerfile (Dockerfile - это файл с конфигами для подключения нужных пакетов сборки окружения)
3.3. nano /config/database.php - конфиг соединения Laravel


4. Чтобы проводить сборки фронта в dev-режиме:
4.1. В контейнере (или на хосте, если ты запускаешь Vite локально) добавь запуск:

npm run dev -- --host 0.0.0.0

Тогда Vite откроет свои файлы по адресу вроде:

http://192.168.x.x:5173/

Это необходимо, поскольку Laravel определяет режим следующим образом:
Если запущен dev-сервер (файл public/hot существует) → подключает по http://localhost:5173.
Если его нет → подключает файлы из public/build/. После npm run dev, Vite создаёт файл:

public/hot

Решение подразумевает удаление файла public/hot: rm -f public/hot
Затем, проект пересобирается, чтобы гарантированно были свежие ассеты: npm run build


Обнови страницу (с кэшем очищенным) — Ctrl+F5 или Cmd+Shift+R.

Теперь Laravel должен подключить ассеты вроде:

<link rel="stylesheet" href="/build/assets/app-abc123.css">
<script type="module" src="/build/assets/app-xyz456.js"></script>


5. Распространённй практикой в Vue считается назначение псевдонимов путей. Например, '@'
Псевдонимы задаются в файле:
/src/vite.config.js

Вот здесь:
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js/vue'),
        }
    },

5.1. Содержимое файла /resources/js/vue/entrypoints/admin/app.js:

import { createApp } from 'vue';
import AdminParts from '@/components/admin/parts/AdminParts.vue'; // @ - это алиас для пути, который пользовательски определён в /vite.config.js

createApp({
	components: { AdminParts },
}).mount('#app');