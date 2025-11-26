# Настройка Git репозитория

## Инициализация репозитория

1. Перейдите в директорию проекта:
```bash
cd WB-Test
```

2. Инициализируйте Git репозиторий:
```bash
git init
```

3. Добавьте все файлы:
```bash
git add .
```

4. Создайте первый коммит:
```bash
git commit -m "Initial commit: WB-Test client application"
```

## Подключение к удаленному репозиторию

1. Создайте репозиторий на GitHub/GitLab/Bitbucket

2. Добавьте remote:
```bash
git remote add origin <repository_url>
```

3. Отправьте код:
```bash
git branch -M main
git push -u origin main
```

## Структура коммитов

Рекомендуется использовать следующие типы коммитов:
- `feat:` - новая функциональность
- `fix:` - исправление ошибок
- `docs:` - изменения в документации
- `refactor:` - рефакторинг кода
- `test:` - добавление тестов

Пример:
```bash
git commit -m "feat: add sales data fetching command"
```

