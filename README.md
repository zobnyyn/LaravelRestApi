# API Организаций

Проект представляет собой API для работы с организациями, их местоположением и видами деятельности. API позволяет выполнять поиск организаций по различным критериям, включая поиск по названию, местоположению и видам деятельности.

## Технологический стек

- PHP 8.3
- Laravel
- MySQL 8.0
- Nginx
- Docker
- Swagger для документации API

## Требования

Для запуска проекта вам потребуется:
- Docker и Docker Compose
- Git

## Развертывание проекта

### 1. Клонирование репозитория

```bash
git clone <url-репозитория>
cd testovoe
```

### 2. Настройка окружения

Создайте файл `.env` из шаблона `.env.example`:

```bash
cp .env.example .env
```

### 3. Запуск проекта с помощью Docker

Соберите Docker-образы и запустите контейнеры:

```bash
docker compose build
docker compose up -d
```

При первом запуске будут выполнены следующие действия:
- Установка зависимостей Composer
- Генерация ключа приложения
- Выполнение миграций и заполнение базы данных тестовыми данными
- Генерация документации Swagger

## Структура проекта

- **app/Models** - модели данных
- **app/Http/Controllers** - контроллеры API
- **app/Http/Resources** - ресурсы для форматирования JSON-ответов
- **app/Exceptions** - обработчики исключений
- **database/migrations** - миграции базы данных
- **database/seeders** - сидеры для заполнения базы тестовыми данными
- **tests** - тесты

## API эндпоинты

### Организации

- `GET /api/organizations` - список всех организаций
- `GET /api/organizations/{id}` - информация о конкретной организации

### Здания

- `GET /api/buildings` - список всех зданий

### Поиск организаций

- `GET /api/organizations/search/name?name=...` - поиск по названию
- `GET /api/organizations/search/building/{buildingId}` - поиск по зданию
- `GET /api/organizations/search/activity/{activityId}` - поиск по виду деятельности
- `GET /api/organizations/search/radius?latitude=...&longitude=...&radius=...` - поиск в радиусе
- `GET /api/organizations/search/rectangle?latMin=...&latMax=...&lngMin=...&lngMax=...` - поиск в прямоугольной области

## Аутентификация

Для доступа к API используется API-ключ, который нужно передавать в заголовке `X-API-KEY`.
По умолчанию в `.env` файле установлен ключ: `change_me_static_api_key`.

## Тестирование

Для запуска тестов выполните:

```bash
docker compose exec app php artisan test
```

## Остановка проекта

Для остановки проекта выполните:

```bash
docker compose down
```

Для остановки и удаления всех данных (включая базу данных):

```bash
docker compose down -v
```

## Устранение проблем

### Проблемы с правами доступа

Если возникают проблемы с правами доступа к файлам в каталогах storage или bootstrap/cache:

```bash
docker compose exec app chmod -R 777 storage bootstrap/cache
```

### Ошибки при запуске миграций

Если при запуске миграций возникают ошибки, можно выполнить их вручную:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## Документация

БД: http://localhost:8080
Документация API доступна по адресу http://localhost/api/docs после запуска проекта. 
Она содержит информацию о всех доступных эндпоинтах, параметрах запросов и форматах ответов.

## Контакты
- tg @zobnyyn
