# URL Shortener

Production-ready сервис сокращения ссылок с аналитикой кликов.

## Стек технологий

- **PHP 8.3 + Laravel 11** — основной фреймворк
- **MySQL 8** — хранение ссылок, пользователей, статистики
- **Redis** — кэширование горячих ссылок (TTL 1 час)
- **RabbitMQ** — асинхронная запись статистики кликов
- **Docker Compose** — оркестрация всех сервисов
- **Tailwind CSS 4** — стилизация веб-интерфейса
- **Vite** — сборка фронтенд-ассетов
- **PHPUnit** — unit и feature тесты (40 тестов)

## Архитектура

```
Request → Controller → Service → Repository → MySQL
                                            ↘ Redis (cache)
Click   → Controller → RabbitMQ (publish) → Worker → ClickRepository → MySQL
```

### Слои приложения

- **Controllers** — валидация входных данных, HTTP-ответы
- **Services** — бизнес-логика, оркестрация
- **Repositories** — доступ к данным через интерфейсы
- **DTOs** — передача данных между слоями без привязки к Eloquent
- **Jobs** — асинхронные задачи (запись кликов через RabbitMQ)

### Принципы SOLID

- **SRP** — каждый класс отвечает за одну задачу
- **OCP** — новые стратегии генерации кодов без изменения существующего кода
- **LSP** — репозитории работают через интерфейсы
- **ISP** — узкие интерфейсы вместо одного большого
- **DIP** — сервисы зависят от абстракций, не от реализаций

## Веб-интерфейс

Полноценный UI на Blade + Tailwind CSS:

- **Регистрация** (`/register`) — создание аккаунта
- **Логин** (`/login`) — вход через сессии
- **Дашборд** (`/dashboard`) — создание коротких ссылок, список ссылок с количеством кликов, удаление
- **Статистика** (`/dashboard/links/{id}/stats`) — таблица кликов (IP, браузер, источник, время)

## API Endpoints

| Метод  | URL                    | Описание                        | Auth    |
|--------|------------------------|---------------------------------|---------|
| POST   | /api/register          | Регистрация                     | -       |
| POST   | /api/login             | Авторизация, получение токена   | -       |
| POST   | /api/links             | Создать короткую ссылку         | Sanctum |
| GET    | /api/links             | Список ссылок пользователя      | Sanctum |
| GET    | /api/links/{id}/stats  | Статистика кликов по ссылке     | Sanctum |
| DELETE | /api/links/{id}        | Удалить ссылку                  | Sanctum |
| GET    | /{code}                | Редирект по короткому коду      | -       |

## Модели данных

### users
| Поле       | Тип          |
|------------|--------------|
| id         | bigint PK    |
| name       | varchar(255) |
| email      | varchar(255) |
| password   | varchar(255) |
| created_at | timestamp    |

### links
| Поле         | Тип          | Описание                  |
|--------------|--------------|---------------------------|
| id           | bigint PK    | -                         |
| user_id      | bigint FK    | владелец ссылки           |
| code         | varchar(10)  | уникальный короткий код   |
| original_url | text         | оригинальный URL          |
| expires_at   | timestamp    | срок действия (nullable)  |
| created_at   | timestamp    | -                         |

### clicks
| Поле       | Тип          | Описание               |
|------------|--------------|------------------------|
| id         | bigint PK    | -                      |
| link_id    | bigint FK    | на какую ссылку кликнули |
| ip_address | varchar(45)  | IP посетителя          |
| user_agent | varchar(500) | браузер посетителя     |
| referer    | varchar(500) | откуда пришёл          |
| clicked_at | timestamp    | время клика            |

## Docker-окружение

| Сервис   | Образ                  | Порт          | Назначение                    |
|----------|------------------------|---------------|-------------------------------|
| app      | php:8.3-fpm + Node 22  | -             | PHP-FPM, Composer, Vite       |
| nginx    | nginx:alpine           | 8080          | Веб-сервер                    |
| mysql    | mysql:8                | 3306          | База данных                   |
| redis    | redis:alpine           | -             | Кэширование                   |
| rabbitmq | rabbitmq:3-management  | 5672 / 15672  | Брокер очередей / UI-панель   |
| worker   | php:8.3-fpm            | -             | Обработка очереди (queue:work)|

## Запуск

```bash
# Поднять контейнеры
docker compose up -d --build

# Установить зависимости
docker compose exec app composer install

# Собрать фронтенд
docker compose exec app npm install
docker compose exec app npm run build

# Применить миграции
docker compose exec app php artisan migrate
```

Приложение будет доступно на `http://localhost:8080`.
RabbitMQ UI — `http://localhost:15672` (guest / guest).

## Тесты

```bash
docker compose exec app php artisan test
```

```
Tests:    40 passed (77 assertions)
Duration: 0.49s
```

## Структура проекта

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php          # API-аутентификация (Sanctum)
│   │   ├── LinkController.php          # API управления ссылками
│   │   ├── RedirectController.php      # Редирект по коду /{code}
│   │   └── Web/
│   │       ├── AuthController.php      # Веб-аутентификация (сессии)
│   │       └── DashboardController.php # Дашборд, статистика
│   └── Requests/
│       ├── CreateLinkRequest.php
│       ├── LoginRequest.php
│       └── RegisterRequest.php
├── Services/
│   ├── LinkServiceInterface.php
│   ├── LinkService.php
│   ├── ClickServiceInterface.php
│   ├── ClickService.php
│   ├── CodeGeneratorInterface.php
│   └── RandomCodeGenerator.php
├── Repositories/
│   ├── LinkRepositoryInterface.php
│   ├── EloquentLinkRepository.php
│   ├── ClickRepositoryInterface.php
│   └── EloquentClickRepository.php
├── DTOs/
│   ├── CreateLinkDTO.php
│   └── ClickDTO.php
├── Models/
│   ├── User.php
│   ├── Link.php
│   └── Click.php
├── Jobs/
│   └── RecordClickJob.php
└── Providers/
    └── AppServiceProvider.php          # Привязка интерфейсов к реализациям

resources/views/
├── layouts/
│   └── app.blade.php                   # Общий layout (navbar, footer)
├── auth/
│   ├── register.blade.php
│   └── login.blade.php
└── dashboard/
    ├── index.blade.php                 # Список ссылок + форма создания
    └── stats.blade.php                 # Статистика кликов

tests/
├── Unit/
│   └── Services/
│       ├── LinkServiceTest.php
│       ├── ClickServiceTest.php
│       └── RandomCodeGeneratorTest.php
└── Feature/
    ├── LinkControllerTest.php
    ├── RedirectControllerTest.php
    ├── WebAuthControllerTest.php
    └── DashboardControllerTest.php
```
