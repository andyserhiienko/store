✅ 1. Примеры CURL для твоих API
1. Регистрация пользователя
curl -X POST http://store.tt/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"secret123"}'

2. Логин
curl -X POST http://store.tt/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"secret123"}'


Ответ будет примерно такой:

{
  "token": "1|ABCxyz..."
}

3. Logout (требует токен Sanctum)
curl -X POST http://store.tt/api/v1/auth/logout \
  -H "Authorization: Bearer 1|ABCxyz..."

4. Добавление пользователя (админ API)

Ты указал AuthController::users, но там ошибка.
Допустим у тебя будет корректный метод создания юзера.

curl -X POST http://store.tt/api/v1/admin/users \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 1|ABCxyz..." \
  -d '{"name":"Admin User","email":"admin@site.com","password":"123456"}'

✅ Нужно ли возвращать cookie с авторизацией?





1️⃣ Регистрация пользователя
curl -X POST http://store.tt/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"test1@mail.com","name":"Test","password":"123456"}'

2️⃣ Логин
curl -X POST http://store.tt/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test1@mail.com","password":"123456"}'


Ответ содержит:

{ "token": "1|Kjhd87gH..." }

3️⃣ Админ создаёт пользователя
curl -X POST http://store.tt/api/v1/admin/users \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 1|Kjhd87gH..." \
  -d '{"email":"admin2@mail.com","name":"Admin2","password":"123456"}'

✔ Вывод