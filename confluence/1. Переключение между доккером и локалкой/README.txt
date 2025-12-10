1. Если помимо Docker установлен Apache или Nginx, то для того, чтобы активировать Docker, необходимо отключить эти сервера, поскольку они перекрывают прослушивание 80го порта, с которым работает Docker: 
sudo systemctl apache2 stop
docker compose up -d

2. Чтобы локальные веб-ресурсы вновь стали доступны: 
docker compose down
sudo systemctl apache2 start