<?php
✅ 8. Как теперь вызываются API (curl)
Регистрация user
curl -X POST http://store.tt/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"user@test.com","name":"Alice","password":"secret"}'

Логин user
curl -X POST http://store.tt/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@test.com","password":"secret"}'

Создание админа
curl -X POST http://store.tt/api/v1/admin/users \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"email":"newadmin@test.com","name":"Boss","password":"secret"}'

Удаление пользователя Logout (требует токен Sanctum)
curl -X POST http://store.tt/api/v1/auth/logout \
  -H "Accept: application/json"
  -H "Content-Type: application/json"
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"