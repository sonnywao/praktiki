# Лабораторные работы №1–4 — «Веб сайт»

Новостной сайт на Laravel. Статьи, категории, пользователи и роли хранятся в базе данных.

## Что сделано

- **Лаба 1 (вёрстка):** разделы «Главная», «Категория», «Журналист», «Админ». Шапка и подвал вынесены в компоненты `header` и `footer`, каркас страницы — `layout`.
- **Лаба 2 (БД, регистрация, статьи):** регистрация и вход по логину и паролю (пароль хранится хешем, логин уникальный), выход из аккаунта. Журналист создаёт статьи, они выводятся на главной (от новых к старым, с пагинацией) и в категории.
- **Лаба 3 (таблицы и связи):** таблицы `roles`, `categories`, `users`, `texts`, связи «один ко многим», внешние ключи, правила удаления заданы явно.
- **Лаба 4 (роли и Middleware):** `RoleMiddleware` ограничивает доступ. Пользователь — главная и категории; журналист — ещё и «Журналист»; администратор — все разделы, включая «Админ».
- **Админка:** редактирование, блокировка и удаление статей, смена ролей пользователей.

## Файлы

```
routes/web.php
app/Http/Controllers/{AuthController,TextController,AdminController}.php
app/Http/Middleware/RoleMiddleware.php
app/Models/{User,Role,Category,Text}.php
database/migrations/0000_01_01_000000_create_roles_table.php
database/migrations/0000_01_01_000001_create_categories_table.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/2026_11_05_000000_create_texts_table.php
database/seeders/DatabaseSeeder.php
database/factories/UserFactory.php
resources/views/components/{layout,header,footer}.blade.php
resources/views/partials/card.blade.php
resources/views/{home,category,journalist,admin}.blade.php
resources/views/auth/{login,register}.blade.php
```

## База данных

| Таблица | Поля | Связь |
|---|---|---|
| `roles` | id, name (уникальное) | 1 роль → много пользователей |
| `categories` | id, name (уникальное) | 1 категория → много статей |
| `users` | id, login (уникальный), password (хеш), role_id | role_id → roles (запрет удаления роли) |
| `texts` | id, heading, text, category_id, user_id, is_blocked, timestamps | category_id → categories (запрет удаления), user_id → users (каскадное удаление) |

## Как запустить

Нужны PHP 8.3+ и Composer.

1. Создать проект Laravel и перейти в него:

```bash
composer create-project laravel/laravel news-site
cd news-site
```

2. Скачать этот репозиторий и скопировать папки `app`, `database`, `routes`, `resources` в `news-site` с заменой файлов.

Windows:

```bash
xcopy /E /Y Ggggg\app app\
xcopy /E /Y Ggggg\database database\
xcopy /E /Y Ggggg\routes routes\
xcopy /E /Y Ggggg\resources resources\
```

Linux / macOS:

```bash
cp -r Ggggg/app Ggggg/database Ggggg/routes Ggggg/resources .
```

3. Убедиться, что в `.env` стоит `DB_CONNECTION=sqlite`, и создать таблицы с тестовыми данными:

```bash
php artisan migrate:fresh --seed
```

4. Запустить сервер и открыть http://127.0.0.1:8000:

```bash
php artisan serve
```

Команды `make:migration` и `make:model` запускать не нужно: миграции и модели уже в репозитории. Если они были созданы раньше, лишние файлы в `database/migrations` (кроме перечисленных выше и стандартных `cache`/`jobs`) нужно удалить, иначе будет ошибка `table already exists`.

## Тестовые пользователи

| Логин | Пароль | Роль |
|---|---|---|
| `admin` | `admin123` | admin |
| `journalist` | `journalist123` | journalist |
| `user` | `user123` | user |

Новые зарегистрированные пользователи получают роль `user`.

## Разделы

| Адрес | Раздел | Кому доступен |
|---|---|---|
| `/` | Главная | всем |
| `/category/{id}` | Категория | всем |
| `/register`, `/login` | Регистрация, вход | гостям |
| `/journalist` | Журналист | journalist, admin |
| `/admin` | Админ | admin |
