# Каталог сервисов

Учебный проект **«Каталог сервисов»**: каталог облачных сервисов с поиском, отзывами, личным кабинетом и админкой.

Представляет собой Веб-приложение, разработанное на **PHP 8.3+, Laravel 13 и СУБД MySQL 8**

| Админка | Светлая тема | Тёмная тема  |
|---|---|---|
| ![Админка](docs/img/admin.png) | ![Сервис](docs/img/service.png) | ![Каталог](docs/img/catalog-dark.png) |

**Содержание**

1. [Что умеет приложение](#1-что-умеет-приложение)
2. [Требования к проекту](#2-требования-к-проекту)
3. [Используемые технологии](#3-используемые-технологии)
4. [Установка и запуск](#4-установка-и-запуск)
5. [Демо-пользователи](#5-демо-пользователи)
6. [Структура каталогов проекта](#6-структура-каталогов-проекта)
7. [Как обрабатывается запрос](#7-как-обрабатывается-запрос)
8. [Модели и миграции](#8-модели-и-миграции)
9. [Маршруты](#9-маршруты)
10. [Админка](#10-админка)
11. [REST API](#11-rest-api)
12. [Тестирование и CI](#12-тестирование-и-ci)

## 1. Что умеет приложение

| Роль | Возможности |
|---|---|
| Гость | Каталог с поиском, фильтрами и страницами, карточка сервиса с галереей и отзывами, форма обратной связи, регистрация и вход |
| Пользователь | то же, что и Гость, и свои отзывы (один на сервис), избранное, профиль, смена пароля |
| Администратор | То же, что и Пользователь, и управление сервисами, категориями, тегами, скриншотами, отзывами, обращениями и пользователями |

## 2. Требования к проекту

| Требование | Реализация | Где смотреть |
|---|---|---|
| Валидация | Классы Form Request, сообщения на русском | `app/Http/Requests`, `lang/ru/validation.php` |
| Шаблонизация, расширяющиеся шаблоны | Blade: `@extends`, `@section`, `@include`, компоненты `<x-...>` | `resources/views/layouts`, `resources/views/components` |
| Подключение стилей и скриптов | `asset()`, `@push` / `@stack` | `resources/views/layouts/main.blade.php`, `public/css`, `public/js` |
| Статические страницы | «О проекте», FAQ, «Конфиденциальность» через `Route::view` | `resources/views/pages` |
| Динамические страницы: галерея, форма, постраничная навигация | Скриншоты с просмотром, форма отзыва, списки по 12 записей | `resources/views/services`, `resources/views/partials/pagination.blade.php` |
| Светлая и тёмная темы | CSS-переменные, выбор хранится в cookie, работает и без JavaScript | `public/css/themes.css`, `ThemeController` |
| Форма обратной связи | Доступна гостям, обращения видны в админке | `FeedbackController` |
| Обработка и сохранение данных на сервере | Контроллеры и Eloquent | `app/Http/Controllers`, `app/Models` |
| Использование стека | PHP, Laravel, MySQL, Apache, Docker | `composer.json`, `docker-compose.yml` |
| Серверная маршрутизация | Именованные маршруты, группы, привязка моделей | `routes/web.php`, `routes/api.php` |
| Тестирование | 36 модульных и функциональных тестов на PHPUnit | `tests` |
| Регистрация и авторизация | Сессии, роли, Middleware, Policy | `app/Http/Controllers/Auth`, `app/Policies` |
| Модели и миграции | 8 моделей Eloquent, 3 файла миграций, демо-данные в сидерах | `app/Models`, `database` |
| Админка | Раздел `/admin` на собственных страницах | `app/Http/Controllers/Admin` |
| Инструменты документации | README, комментарии PHPDoc, диаграммы Mermaid | этот файл |
| Система контроля версий | Git и GitHub, проверка каждого push в GitHub Actions | `.github/workflows/tests.yml` |

## 3. Используемые технологии

| Задача | Технология |
|---|---|
| Язык программирования | PHP 8.3–8.5 |
| Фреймворк | Laravel 13 |
| База данных | MySQL 8, Eloquent ORM |
| Шаблоны | Blade, обычные CSS и JavaScript без сборки (Node.js не нужен) |
| Тесты | PHPUnit, SQLite в памяти |
| Зависимости | Composer |
| Веб-сервер | Apache |
| Запуск для демонстрации | Docker Compose, make |

## 4. Установка и запуск

Проект рассчитан на Windows 11, все команды выполняются в cmd.

Необходимо предварительно установить:

[Docker Desktop](https://docs.docker.com/desktop/setup/install/windows-install/), Git и make.

PHP, Composer и MySQL ставить не надо: они работают в контейнерах докера.

### 4.1. Запуск

Запустите Docker Desktop.

Из каталога, где будет располагаться данный проект, запустить cmd.
В консоли выполнить следующие команды:

```bat
git clone https://github.com/Perefurgon/service-store.git
cd service-store
make
```

Первый запуск занимает несколько минут. Будут скачаны файлы проекта из GitHub-репозитория, и make создаст образы, соберёт приложение, создаст таблицы и загрузит демо-данные.

| Адрес | Запускает |
|---|---|
| http://localhost:8080 | Веб-приложение "Каталог сервисов" |
| http://localhost:8081 | phpMyAdmin, пользователь: `service_store` пароль: `service_store` |

Готовые настройки лежат в файле `.env`, менять его не нужно. Он хранится в репозитории только для учебного запуска: на настоящем сервере так не делают.

Без make то же самое делает одна команда:

```bat
docker compose up -d --build --wait
```

### 4.2. Команды make 

| Команда | Действие |
|---|---|
| `make` | Запустить; после изменения кода пересобрать и запустить заново |
| `make down` | Остановить, данные сохранятся |
| `make logs` | Журнал приложения |
| `make test` | Запустить тесты |
| `make fresh` | Вернуть исходные демо-данные (изменения в базе удалятся) |
| `make shell` | Командная строка внутри контейнера, например для `php artisan` |
| `make clean` | Остановить и удалить базу и загруженные скриншоты |

### 4.3. Контейнеры

| Служба | Образ | Назначение |
|---|---|---|
| `app` | собирается из `Dockerfile`: PHP 8.4 и Apache | Веб-приложение "Каталог сервисов" |
| `mysql` | `mysql:8.4` | База данных, хранится в томе `mysql-data` |
| `phpmyadmin` | `phpmyadmin:5` | Просмотр базы в браузере |

### 4.4. Если что-то не работает

| Проблема | Решение |
|---|---|
| `Cannot connect to the Docker daemon` или ошибка `dockerDesktopLinuxEngine` | Запустите Docker Desktop и дождитесь, пока он будет готов |
| `port is already allocated` или порт занят | Поменяйте `APP_PORT` или `PMA_PORT` в `.env` и снова выполните `make` |

## 5. Демо-пользователи

Для простоты пароль совпадает с логином.

| Логин | Пароль | Роль |
|---|---|---|
| `admin` | `admin` | Администратор |
| `alexey` | `alexey` | Пользователь |
| `olga`, `sergey`, `anna` | такой же, как логин | Пользователь |

## 6. Структура каталогов проекта

```text
app/
  Enums/               модели оплаты и статусы обращений
  Http/
    Controllers/       контроллеры сайта; Admin - админка, Auth - вход, Api - JSON
    Middleware/        проверка роли администратора и блокировки
    Requests/          валидация форм
    Resources/         представление моделей в JSON
  Models/              модели Eloquent
  Observers/           пересчёт рейтинга и сброс кэша
  Policies/            права на отзывы
  Services/            рейтинг, скриншоты, кэш меню категорий
  Support/             фильтр каталога
database/
  migrations/          структура БД
  seeders/             демо-данные
  factories/           данные для тестов
public/                точка входа index.php, стили, скрипты, картинки
resources/views/       шаблоны Blade
routes/                web.php - сайт, api.php - REST API
tests/                 тесты
docker/                настройки контейнера приложения
Dockerfile, docker-compose.yml, Makefile
```

## 7. Как обрабатывается запрос

Приложение построено по шаблону MVC. Пример: пользователь отправляет отзыв.

```mermaid
sequenceDiagram
    actor U as Браузер
    participant R as Маршрут и Middleware
    participant F as ReviewRequest
    participant C as ReviewController
    participant M as Модель Review
    participant O as ReviewObserver
    participant DB as MySQL
    U->>R: POST /services/notion/reviews
    R->>R: CSRF-токен, сессия, вход выполнен?
    R->>F: проверить оценку и текст
    alt есть ошибки
        F-->>U: возврат к форме с сообщениями
    else данные верны
        F->>C: store()
        C->>M: save()
        M->>DB: INSERT
        M->>O: событие saved
        O->>DB: пересчёт рейтинга сервиса
        C-->>U: перенаправление на страницу сервиса
    end
```

## 8. Модели и миграции

**Миграция** описывает структуру таблиц кодом на PHP. Команда `php artisan migrate` создаёт таблицы одинаково на любом компьютере, а `php artisan migrate:rollback` отменяет изменения.
**Модель** - это класс, через который код работает с таблицей: `Service::where('slug', 'notion')->first()`.

| Миграция | Таблицы |
|---|---|
| `..._create_users_and_roles_tables` | `users`, `roles`, `role_user` |
| `..._create_catalog_tables` | `categories`, `tags`, `services`, `service_tag`, `screenshots` |
| `..._create_activity_tables` | `reviews`, `favorites`, `feedback` |

```mermaid
erDiagram
    users ||--o{ role_user : ""
    roles ||--o{ role_user : ""
    categories ||--o{ services : "содержит"
    services ||--o{ service_tag : ""
    tags ||--o{ service_tag : ""
    services ||--o{ screenshots : "галерея"
    services ||--o{ reviews : "получает"
    users ||--o{ reviews : "пишет"
    users ||--o{ favorites : ""
    services ||--o{ favorites : ""
    users |o--o{ feedback : "отправляет"

    users {
        bigint id PK
        varchar username UK
        varchar email UK
        varchar password "хэш"
        varchar display_name
        boolean enabled
    }
    roles {
        bigint id PK
        varchar name UK
    }
    categories {
        bigint id PK
        varchar name UK
        varchar slug UK
        varchar description
    }
    tags {
        bigint id PK
        varchar name UK
        varchar slug UK
    }
    services {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar slug UK
        varchar short_description
        mediumtext description
        varchar website_url
        varchar logo_url
        varchar pricing_model
        decimal price_from
        decimal avg_rating
        int reviews_count
    }
    screenshots {
        bigint id PK
        bigint service_id FK
        varchar file_path
        varchar caption
        int sort_order
    }
    reviews {
        bigint id PK
        bigint service_id FK
        bigint user_id FK
        tinyint rating
        text text
        boolean hidden
    }
    feedback {
        bigint id PK
        bigint user_id FK "пусто у гостя"
        varchar name
        varchar email
        varchar subject
        text message
        varchar status
    }
```

Важные ограничения: один отзыв пользователя на сервис (уникальный индекс), категорию с сервисами удалять нельзя (`restrictOnDelete`), вместе с сервисом удаляются его отзывы и скриншоты (`cascadeOnDelete`).

## 9. Маршруты

Полный список: `make shell`, затем `php artisan route:list --except-vendor`.

| Метод | Адрес | Назначение |
|---|---|---|
| GET | `/` | Главная |
| GET | `/services` | Каталог: `?q=`, `category`, `tag`, `pricing`, `sort`, `page` |
| GET | `/services/{slug}` | Страница сервиса |
| GET | `/categories/{slug}` | Сервисы категории |
| GET | `/about`, `/faq`, `/privacy` | Статические страницы |
| GET, POST | `/feedback` | Обратная связь |
| GET, POST | `/register`, `/login` | Регистрация и вход |
| POST | `/logout`, `/theme` | Выход, смена темы |
| GET, PUT | `/profile` | Профиль |
| PUT | `/profile/password` | Смена пароля |
| GET | `/favorites` | Избранное |
| POST | `/services/{slug}/favorite` | Добавить в избранное или убрать |
| POST | `/services/{slug}/reviews` | Новый отзыв |
| PUT, DELETE | `/reviews/{id}` | Изменить или удалить отзыв |
| разные | `/admin/...` | Админка |

## 10. Админка

Адрес: `/admin`, вход под `admin` / `admin`. Доступ проверяет middleware `EnsureUserIsAdmin`: гость попадёт на страницу входа, обычный пользователь получит ошибку 403.

| Раздел | Что можно делать |
|---|---|
| Панель | Количество сервисов, категорий, пользователей и новых обращений |
| Сервисы | Добавлять, изменять, удалять, назначать теги, загружать скриншоты |
| Категории и теги | Добавлять, изменять, удалять |
| Отзывы | Скрывать, показывать, удалять; рейтинг пересчитывается сам |
| Обращения | Читать, фильтровать и менять статус |
| Пользователи | Блокировать, выдавать и снимать роль администратора |

## 11. REST API

Только чтение, ответы в JSON, не более 60 запросов в минуту с одного адреса.

| Запрос | Ответ |
|---|---|
| `GET /api/services` | Список по 12 записей, фильтры те же, что в каталоге |
| `GET /api/services/{slug}` | Один сервис или 404 |
| `GET /api/categories` | Категории с количеством сервисов |

## 12. Тестирование и CI

Для запуска тестов нужно выполнить команду:

```bat
make test
```

| Файл теста | Что проверяет |
|---|---|
| `tests/Unit/CatalogFilterTest.php` | Разбор фильтров каталога |
| `tests/Feature/CatalogTest.php` | Страницы, поиск, фильтры, 404, темы, демо-данные |
| `tests/Feature/AuthTest.php` | Регистрация, вход, блокировка, профиль |
| `tests/Feature/ReviewTest.php` | Отзывы, права на них, рейтинг, избранное |
| `tests/Feature/FeedbackTest.php` | Форма обратной связи и сообщения об ошибках |
| `tests/Feature/AdminTest.php` | Доступ в админку и все её действия |
| `tests/Feature/ApiTest.php` | REST API |

GitHub Actions при каждом 'git push' проверяет стиль кода, выполняет миграции на настоящем MySQL 8.4, запускает тесты, проверяет запуск в Docker и работу Makefile в cmd.


