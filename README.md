# Форма заявки (PHP + PostgreSQL)

Веб-форма с полями: имя, email, телефон. Отправка через `fetch` без перезагрузки страницы. Данные сохраняются в PostgreSQL.

## Требования

- PHP 8.x (расширения: `pdo_pgsql`, `pgsql`, `mbstring`)
- PostgreSQL

## Структура проекта

```
back/
├── index.php              — страница с формой
├── api/submit.php         — обработчик (валидация, проверка дубликата, INSERT)
├── assets/form.js         — отправка формы через fetch
├── assets/style.css       — стили
├── config/
│   ├── database.example.php
│   ├── database.php       — создаётся локально (не коммитить)
│   └── pdo.php
└── sql/
    ├── 01_create_database.sql
    └── 02_create_table.sql
```

## Установка

### 1. Настройка подключения к БД

Скопируйте шаблон конфигурации:

```bash
copy config\database.example.php config\database.php
```

Откройте `config/database.php` и укажите **свой** пароль пользователя `postgres`:

```php
'password' => 'your_password_here',
```

> Файл `config/database.php` содержит секреты и не должен передаваться вместе с реальным паролем. Для проверки используйте свой локальный пароль PostgreSQL.

### 2. Создание базы данных и таблицы

Из корня проекта выполните:

```bash
psql -U postgres -f sql/01_create_database.sql
psql -U postgres -d applications_db -f sql/02_create_table.sql
```

Проверка:

```bash
psql -U postgres -d applications_db -c "\dt"
```

Должна появиться таблица `applications`.

### 3. Запуск PHP-сервера

```bash
cd back
php -S localhost:8000
```

Откройте в браузере: **http://localhost:8000**

> Страницу нужно открывать через локальный сервер, а не двойным кликом по файлу (`file://`).

## Поведение формы

| Ситуация | Результат |
|----------|-----------|
| Успешная отправка | Форма скрывается, показывается сообщение об успехе |
| Неверный email или телефон | Ошибка над формой |
| Повторная заявка с тем же именем, email или телефоном за 5 минут | Заявка не сохраняется, ошибка над формой |

## Проверка сохранённых данных

```bash
psql -U postgres -d applications_db -c "SELECT id, name, email, phone, created_at FROM applications ORDER BY id DESC;"
```

Или через **pgAdmin**: `applications_db` → Schemas → public → Tables → applications → View/Edit Data.

## Защита от SQL-инъекций

Все запросы к БД выполняются через PDO prepared statements (`prepare` + `execute` с плейсхолдерами).
