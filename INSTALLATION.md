# Инструкция по установке и использованию

## Требования

- PHP 8.1+
- MySQL 5.7+
- Composer
- Laravel 8 проект

## Установка

### Вариант 1: Интеграция в существующий Laravel проект

1. Скопируйте файлы из этого репозитория в ваш Laravel проект:

```bash
# Скопируйте миграции
cp -r database/migrations/* /path/to/your/laravel/project/database/migrations/

# Скопируйте команду
cp -r app/Console/Commands/* /path/to/your/laravel/project/app/Console/Commands/

# Скопируйте модели
cp -r app/Models/* /path/to/your/laravel/project/app/Models/
```

2. Установите зависимости (если еще не установлены):
```bash
composer require guzzlehttp/guzzle
```

3. Настройте подключение к БД в файле `.env`:
```
DB_CONNECTION=mysql
DB_HOST=your_database_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. Выполните миграции:
```bash
php artisan migrate
```

### Вариант 2: Создание нового Laravel проекта

1. Создайте новый Laravel проект:
```bash
composer create-project laravel/laravel wb-test
cd wb-test
```

2. Скопируйте файлы из этого репозитория:
```bash
# Скопируйте все файлы из репозитория в проект
```

3. Установите зависимости:
```bash
composer install
```

4. Скопируйте файл окружения:
```bash
cp .env.example .env
```

5. Сгенерируйте ключ приложения:
```bash
php artisan key:generate
```

6. Настройте подключение к БД в файле `.env`

7. Выполните миграции:
```bash
php artisan migrate
```

## Использование команды

### Базовое использование

Получить все данные за последние 30 дней:
```bash
php artisan api:fetch
```

### Получение конкретного типа данных

```bash
# Только продажи
php artisan api:fetch --type=sales

# Только заказы
php artisan api:fetch --type=orders

# Только склады
php artisan api:fetch --type=stocks

# Только доходы
php artisan api:fetch --type=incomes
```

### Указание периода

```bash
php artisan api:fetch --dateFrom=2024-01-01 --dateTo=2024-01-31
```

### Изменение лимита записей

```bash
php artisan api:fetch --limit=100
```

### Комбинирование параметров

```bash
php artisan api:fetch --type=sales --dateFrom=2024-01-01 --dateTo=2024-01-31 --limit=200
```

## Структура базы данных

После выполнения миграций создаются следующие таблицы:

- **sales** - Продажи
- **Orders** - Заказы (требуется заглавная буква `O`)
- **stocks** - Склады
- **incomes** - Доходы

Каждая таблица содержит:
- Основные поля для хранения данных из API
- Поле `data` (JSON) для хранения полных данных записи
- Индексы для оптимизации запросов
- Timestamps (created_at, updated_at)

## Логирование

Все ошибки логируются в файл `storage/logs/laravel.log`. Проверяйте этот файл при возникновении проблем.

## Автоматизация

Для автоматического получения данных можно настроить cron:

```bash
# Добавьте в crontab
0 2 * * * cd /path/to/project && php artisan api:fetch >> /dev/null 2>&1
```

Это будет запускать команду каждый день в 2:00 ночи.

## Примечания

- Команда автоматически обрабатывает пагинацию
- Дубликаты обновляются через `updateOrCreate`
- Все данные сохраняются в JSON поле `data` для полной информации
- API настройки захардкожены в команде, при необходимости можно вынести в конфиг

