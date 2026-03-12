# Мини-CRM для сбора заявок

## Описание
Проект реализует систему приёма заявок с сайта через виджет, админ-панель для управления и API для статистики. Используется Laravel 12, PHP 8.4, пакеты Spatie (permissions, media).

## Требования
- PHP 8.4
- Composer
- MySQL / MariaDB
- Node.js (только для сборки фронта аутентификации, если используется Breeze)

## Установка

### Локально
1. Клонируйте репозиторий
2. `composer install`
3. Скопируйте `.env.example` в `.env` и настройте подключение к БД
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `npm install && npm run dev`
7. `php artisan serve`

### Через Docker
1. `docker-compose up -d`
2. Войдите в контейнер: `docker exec -it crm-app bash`
3. Выполните миграции и сиды: `php artisan migrate --seed`
4. Сайт доступен по `http://laracrm`

## Данные для входа
- Администратор: admin@example.com / password
- Менеджер: manager@example.com / password (если создан)

## Виджет
Страница виджета: `/widget`. Для встраивания на другой сайт используйте iframe:
```html
<iframe src="http://ваш-домен/widget" width="100%" height="500" style="border:none;"></iframe>
