# Тестовое задание сокращение ссылок на Laravel + Filament 3

## Основные файлы проекта

```text
app/Models/ShortLink.php
app/Models/LinkClick.php
app/Http/Controllers/RedirectShortLinkController.php
app/Filament/Resources/ShortLinkResource.php
app/Filament/Resources/ShortLinkResource/RelationManagers/ClicksRelationManager.php
database/migrations/*_create_short_links_table.php
database/migrations/*_create_link_clicks_table.php
routes/web.php
```

## Установка

Установить зависимости:
```
composer install
```

Создать .env (копию из .env.example)

Сгенерировать ключ
```
php artisan key:generate
```

Настроить подключение к базе данных в .env (я использовал sqlite)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

запуск
```
php artisan serve
```
